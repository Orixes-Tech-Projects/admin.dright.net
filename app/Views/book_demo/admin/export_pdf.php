<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book Demo Requests — PDF Export</title>
<style>
:root{
  --dk:#0f3d2e;--ac:#0E7C4A;--line:#d5e5db;--muted:#3d6554;--bg:#eef6f1;
}
*{box-sizing:border-box}
body{
  margin:0;font-family:Calibri,Segoe UI,Arial,sans-serif;color:#12382c;background:#f4f7f5;
  font-size:12px;line-height:1.4;
}
.toolbar{
  position:sticky;top:0;z-index:10;
  display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap;
  padding:12px 18px;background:#0f3d2e;color:#fff;
  box-shadow:0 6px 18px rgba(15,61,46,.25);
}
.toolbar strong{font-size:14px}
.toolbar .acts{display:flex;gap:8px;flex-wrap:wrap}
.toolbar button,.toolbar a{
  appearance:none;border:0;border-radius:8px;min-height:36px;padding:0 14px;
  font:inherit;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;
}
.btn-print{background:#19A463;color:#fff}
.btn-back{background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.25)!important}
.sheet{
  max-width:1100px;margin:18px auto 28px;background:#fff;
  border:1px solid var(--line);border-radius:14px;overflow:hidden;
  box-shadow:0 10px 28px rgba(15,61,46,.08);
}
.head{
  padding:22px 24px 16px;
  background:linear-gradient(135deg,#0c3226,#0f3d2e 50%,#0E7C4A);
  color:#fff;
}
.head h1{margin:0 0 6px;font-size:22px;letter-spacing:-.02em}
.head p{margin:0;color:#d5eee3;font-size:12px}
.meta{
  display:flex;flex-wrap:wrap;gap:8px 16px;padding:12px 24px;
  background:#e8f6ee;border-bottom:1px solid var(--line);color:var(--muted);font-weight:600;
}
.wrap{padding:16px 20px 22px;overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:900px}
th,td{padding:9px 10px;border:1px solid var(--line);vertical-align:top;text-align:left}
th{
  background:#0E7C4A;color:#fff;font-size:11px;letter-spacing:.02em;
  text-transform:uppercase;white-space:nowrap;
}
tbody tr:nth-child(even) td{background:#f5faf7}
td.num{text-align:center;font-weight:700;color:var(--dk);width:40px}
.foot{
  padding:12px 24px 18px;border-top:1px solid var(--line);
  color:#5f7f70;font-size:11px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;
}
.empty{padding:40px;text-align:center;color:var(--muted);font-weight:600}
@media print{
  body{background:#fff}
  .toolbar{display:none!important}
  .sheet{margin:0;border:0;border-radius:0;box-shadow:none;max-width:none}
  .head{-webkit-print-color-adjust:exact;print-color-adjust:exact}
  th,tbody tr:nth-child(even) td,.meta{-webkit-print-color-adjust:exact;print-color-adjust:exact}
  @page{size:A4 landscape;margin:12mm}
}
</style>
</head>
<body>
<div class="toolbar">
  <strong>PDF preview — Book Demo Requests</strong>
  <div class="acts">
    <button type="button" class="btn-print" onclick="window.print()">Download / Print PDF</button>
    <a class="btn-back" href="<?= esc($path) ?>book-demo">Back to list</a>
  </div>
</div>

<div class="sheet">
  <div class="head">
    <h1>D-RIGHT Technologies — Book Demo Requests</h1>
    <p>GITEX Global 2026 · Hall 44 · Stand H44-B20 · Ignite Pakistan Pavilion</p>
  </div>
  <div class="meta">
    <span>Generated: <?= esc($generated) ?></span>
    <span>Total: <?= (int) $total ?></span>
    <?php if (!empty($filters['keyword'])) { ?><span>Search: <?= esc($filters['keyword']) ?></span><?php } ?>
    <?php if (!empty($filters['country'])) { ?><span>Country: <?= esc($filters['country']) ?></span><?php } ?>
    <?php if (!empty($filters['from'])) { ?><span>From: <?= esc($filters['from']) ?></span><?php } ?>
    <?php if (!empty($filters['to'])) { ?><span>To: <?= esc($filters['to']) ?></span><?php } ?>
  </div>

  <div class="wrap">
    <?php if (empty($rows)) { ?>
      <div class="empty">No requests match the current filters.</div>
    <?php } else { ?>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Full name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Country</th>
            <th>Demo for</th>
            <th>Reason</th>
            <th>Submitted</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r) { ?>
          <tr>
            <td class="num"><?= (int) $r['no'] ?></td>
            <td><?= esc($r['name']) ?></td>
            <td><?= esc($r['phone']) ?></td>
            <td><?= esc($r['email']) ?></td>
            <td><?= esc($r['country']) ?></td>
            <td><?= esc($r['products']) ?></td>
            <td><?= esc($r['reason']) ?></td>
            <td><?= esc($r['submitted']) ?></td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    <?php } ?>
  </div>

  <div class="foot">
    <span>Confidential · D-RIGHT Technologies (Pvt.) Ltd. · Islamabad, Pakistan</span>
    <span>www.dright.net</span>
  </div>
</div>

<script>
window.addEventListener('load', function () {
  // Give user a moment to see preview, then open print dialog for Save as PDF
  setTimeout(function () { window.print(); }, 400);
});
</script>
</body>
</html>
