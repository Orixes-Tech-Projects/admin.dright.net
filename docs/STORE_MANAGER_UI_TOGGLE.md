# Store Manager UI Toggle (Extended ↔ Laris Pack)

**Date:** 2026-12-16  
**Product:** ClinTa Extended / ClinTa Laris (shared codebase: `clinta-extended`)  
**Status:** Implemented

---

## Purpose

Some hospitals stay on **ClinTa-Extended** and still use the classic store-manager forms/grids. Flipping the whole hospital to `app_version = ClinTa-Laris` was causing form/grid errors and training disruption.

This change adds a **hospital-wide AdminSetting** so administrators can choose:

| Value | Behavior |
|-------|----------|
| `classic` (default) | Current Extended store-manager nav, dashboard, forms, grids, modals |
| `laris` | Full ClinTa-Laris store-manager pack (nav, dashboard, forms, grids, modals, requisitions, item types, waste, goods-exit Laris UI) |

`app_version` stays **ClinTa-Extended**. Other roles (reception, lab, accounts, etc.) are unchanged.

When `app_version` is already **ClinTa-Laris**, store UI is always Laris (setting is forced/locked).

---

## How to enable

### 1. Create the setting row (per hospital database)

**Option A — automatic (recommended):** Open **Admin → System Settings** once.  
`Admin_setting::getAdminSettingData()` calls `ensureStoreManagerUiSetting()` and inserts the row if missing (`classic` default).

**Option B — manual SQL:**

```sql
-- File: db/alter-2026-12-16-store-manager-ui.sql
INSERT INTO clinta."AdminSettings" ("Key", "Name", "Description", "OrderNo")
SELECT 'store_manager_ui', 'Store Manager UI', 'classic', 0
WHERE NOT EXISTS (
	SELECT 1 FROM clinta."AdminSettings" WHERE "Key" = 'store_manager_ui'
);
```

### 2. Flip the setting

**In hospital app (Admin → System Settings):**

- Find **Store Manager UI**
- Choose **Classic (Current Extended)** or **Laris Store Manager Pack**
- Save

Configure only on the **hospital Admin Settings** page in `clinta-extended` (not on admin.dright.net).

### 3. Store-manager users re-login / refresh

Nav, dashboard, and inventory screens switch immediately based on the setting.

---

## Helpers

Defined in `application/helpers/common_helper.php`:

```php
clinta_store_manager_ui()           // 'classic' | 'laris'
clinta_store_manager_ui_is_laris()  // true when pack is Laris
```

Rules:

1. If `app_version === ClinTa-Laris` → always `laris`
2. Else if `store_manager_ui === laris` → `laris`
3. Else → `classic`

---

## What switches when set to Laris

| Layer | Classic | Laris pack |
|-------|---------|------------|
| Navigation | `navigations/store-manager-navigation.php` | `navigations/laris/store-manager-navigation.php` |
| Dashboard | `dashboard/store-manager.php` | `dashboard/laris/store-manager.php` |
| Assets CSS/JS | Extended theme | Laris CSS + DataTables scripts **for store-manager sessions only** |
| Inventory views | classic / `inner_html` | `views/inventory/**/laris/**` |
| Goods exit / assets | classic goods-exit | `load_goods_exit_view()` → laris overrides |
| Grids | `store_stock_data`, etc. | `laris_store_stock_data`, requisitions, waste endpoints |
| Product codes | `PRT-` | `ITM-` |
| Schema | classic tables | Ensures `laris_item_types`, requisitions, product columns |

Lab/clinical Laris UI (phlebotomist, pathologist, sample consumption, etc.) still requires full `app_version = ClinTa-Laris`.

---

## Schema safety

When UI = `laris`, `Inventory` construct calls (best-effort, non-blocking):

- `ensureLarisItemTypesSchema()`
- `ensureLarisItemTypeSettingsSchema()`
- `ensureLarisStoreRequisitionTables()`
- `ensureLarisProductColumns()`

These use `CREATE TABLE IF NOT EXISTS` / column ensures so missing Laris tables do not hard-crash pages.

**Default remains `classic`** so existing Extended hospitals are unchanged until an admin opts in.

---

## Permissions bridge

Laris-only store keys were added to classic `application/config/access_levels.php` for `AccessLevelStoreManager`:

- Nav: `navigation_distribution_dispatch`, `navigation_store_requisitions`, `navigation_distribution_departments`, `navigation_item_departments`
- Actions: `view_store_requisitions`, `approve_store_requisition`
- Group: **Product Departments** (`InventoryItemDepartments`)

After enabling Laris UI, review store-manager user access templates so new menu keys are granted.

---

## Key files changed

### clinta-extended

| File | Change |
|------|--------|
| `db/alter-2026-12-16-store-manager-ui.sql` | Seed `store_manager_ui` |
| `application/helpers/common_helper.php` | Helpers + goods-exit loader + route guards |
| `application/views/admin/_admin_setting_form_fields.php` | Admin select classic/laris |
| `application/config/access_levels.php` | Laris store permission keys |
| `application/views/header.php` | Store-manager Laris nav + assets |
| `application/views/footer.php` | Laris DataTables when pack active |
| `application/controllers/Module.php` | Laris store dashboard + AJAX |
| `application/controllers/Inventory.php` | View/API gates + schema ensure |
| `application/controllers/Html.php` | Store-related Laris gates |
| `application/controllers/Serversidedatatable.php` | Store grid gates |
| `application/controllers/Datatable.php` | Store list/code gates |
| `application/controllers/Admin.php` | Goods-exit / store distribution views |
| `application/models/Inventory_model.php` | Store Laris logic uses helper |
| `application/models/Store_manager_dashboard_model.php` | Dashboard gate |
| `application/models/Laris_direct_issue_model.php` | Direct issue gate |

### admin.dright.net

| File | Change |
|------|--------|
| `app/Views/extended/extended_profile_detail.php` | Fixed ClinTa-Laris option **value** (`ClinTa-Laris`). `store_manager_ui` is **not** edited here — only on hospital Admin Settings. |

---

## Risks / notes

1. **Category / item types:** Classic nested categories vs Laris `laris_item_types` can look empty until item types are configured.
2. **Lab receive loop:** Lab-side Laris receive/requisition screens still need full Laris `app_version` (or lab users stay on classic receive paths).
3. **AdminSettings save:** Portal/update only updates existing keys — run the SQL seed first or the field will not appear / not persist.
4. **Training:** Switch during a quiet window; brief store users on Laris nav (Issuance, Procurement, Assets sections).

---

## Test checklist

- [ ] SQL seed applied; setting appears as **Classic** by default
- [ ] Store-manager login with `classic`: old nav + stock list + issue stock work (no errors)
- [ ] Set to `laris`, refresh: Laris nav + Laris dashboard load
- [ ] Current stock grid loads (`laris_store_stock_data`)
- [ ] Issue stock modal / dispatch opens and saves
- [ ] Requisitions list opens (empty OK)
- [ ] Products / item types screens open without SQL errors
- [ ] Goods exit / assets stock uses Laris views
- [ ] Set back to `classic`: old UI restored
- [ ] Non–store-manager roles still see Extended (not hospital-wide Laris theme)
- [ ] Hospital with `app_version = ClinTa-Laris`: setting locked to Laris; store UI unchanged
- [ ] Setting is available on hospital Admin Settings only (not admin.dright.net profile)
- [ ] admin.dright.net: ClinTa Laris dropdown saves `ClinTa-Laris` (not Extended)

---

## Rollback

1. Set `store_manager_ui` back to `classic` and save  
2. Or: `UPDATE clinta."AdminSettings" SET "Description" = 'classic' WHERE "Key" = 'store_manager_ui';`  
3. No need to reverse code deploy for emergency rollback of UX
