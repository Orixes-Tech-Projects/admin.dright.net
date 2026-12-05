<link rel="stylesheet" href="<?= $template ?>vendors/dataTable/datatables.min.css" type="text/css">
<link rel="stylesheet" href="<?= $template ?>vendors/select2/css/select2.min.css" type="text/css">
<?php

$session = session();
$SessionFilters = $session->get('ExtendedProfileFilters');
$URL = $FullName = $Status = '';
if (isset($SessionFilters['URL']) && $SessionFilters['URL'] != '') {
    $URL = $SessionFilters['URL'];
}
if (isset($SessionFilters['FullName']) && $SessionFilters['FullName'] != '') {
    $FullName = $SessionFilters['FullName'];
}
if (isset($SessionFilters['Status']) && $SessionFilters['Status'] != '') {
    $Status = $SessionFilters['Status'];
}
?>
<div class="row">
    <div class="col-md-12">
        <div class="accordion accordion-primary custom-accordion">
            <div class="accordion-row <?= ((isset($SessionFilters) && $SessionFilters != '' && count($SessionFilters) > 0) ? 'open' : '') ?>">
                <a href="#" class="accordion-header">
                    <span>Search Filters <small>( Click to Search Records From Filter )</small></span>
                    <i class="accordion-status-icon close fa fa-chevron-up"></i>
                    <i class="accordion-status-icon open fa fa-chevron-down"></i>
                </a>
                <div class="accordion-body">
                    <form method="post" name="AllExtendedFilterForm" id="AllExtendedFilterForm"
                          onsubmit="SearchFilterFormSubmit('AllExtendedFilterForm');">
                        <div class="row mt-2">
                            <div class="col-md-3 ">
                                <label class="form-control-label no-padding-right">SubDomain Url:</label>
                                <input type="text" id="URL" name="URL" placeholder=" URL"
                                       class="form-control " value="<?= $URL; ?>"
                                       data-validation-engine="validate[required]"
                                />
                            </div>
                            <div class="col-md-3">
                                <label class="form-control-label no-padding-right">Full Name</label>
                                <input type="text" id="FullName" name="FullName" placeholder=" FullName"
                                       class="form-control " value="<?= $FullName; ?>"
                                       data-validation-engine="validate[required]"
                                />
                            </div>
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="col-sm-4">Status</label>
                                    <div class="col-sm-12">
                                        <select id="Status" name="Status" class="form-control"
                                                data-validation-engine="validate[required]">
                                            <option value="">Please Select</option>

                                            <option value="active" <?= (isset($Status) && $Status == 'active') ? 'selected' : '' ?>
                                            >Active
                                            </option>
                                            <option value="block" <?= (isset($Status) && $Status == 'block') ? 'selected' : '' ?>
                                            >Block
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3" style="margin-top: 33px;">
                                <button style="border-radius: 0.2rem !important;" class="btn btn-outline-success btn-sm"
                                        onclick="SearchFilterFormSubmit('AllExtendedFilterForm');"
                                        type="button">Search!
                                </button>
                                <button style="border-radius: 0.2rem !important;" class="btn btn-outline-danger btn-sm"
                                        onclick="ClearAllFilter('ExtendedProfileFilters');"
                                        type="button">Clear
                                </button>
                            </div>
                            <div class="col-md-12 mt-3" id="FilterResponse"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card mt-3">
    <div class="card-header">
        <h4>List Of All Extended / Online Pharmacy Profiles
            <button style="float: right; border-radius: 5px;" type="button" onclick="AddProfile()"
                    class="btn btn-primary btn-sm">
                Add Profile
            </button>
        </h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="record" class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th data-priority="1">#</th>
                    <th data-priority="1">Name</th>
                    <th data-priority="6">City</th>
                    <th data-priority="3">Database Name</th>
                    <th data-priority="4">SubDomain Url</th>
                    <th data-priority="2">Status</th>
                    <th data-priority="2">Intellisist Atlas</th>
                    <th data-priority="2">WhatsApp</th>
                    <th data-priority="1">Actions</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .grid-status-select {
            min-width: 125px;
            border-radius: 5px;
            height: 34px;
            padding: 0.25rem 0.75rem;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            appearance: auto;
        }
        .grid-status-select.status-active {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: 1px solid #15803d;
            color: #fff;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25);
        }
        .grid-status-select.status-inactive {
            background: linear-gradient(135deg, #f87171, #dc2626);
            border: 1px solid #b91c1c;
            color: #fff;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);
        }
        .grid-status-select.status-active:focus,
        .grid-status-select.status-inactive:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        .grid-status-select option {
            background: #fff;
            color: #1e293b;
            font-weight: 500;
        }
        .whatsapp-key-btn {
            width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            line-height: 1;
            box-shadow: 0 2px 6px rgba(27, 46, 75, 0.2);
        }
        .whatsapp-key-btn i {
            font-size: 13px;
        }
        .whatsapp-key-btn:hover,
        .whatsapp-key-btn:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
    </style>

    <!-- WhatsApp Key Modal -->
    <div class="modal" id="WhatsappKeyModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document" style="min-width: 50%;">
            <div class="modal-content" style="border-radius: 5px;">
                <form method="post" name="WhatsappKeyForm" id="WhatsappKeyForm"
                      onsubmit="SaveWhatsappKey(); return false;">
                    <input type="hidden" name="UID" id="WhatsappProfileUID" value="0">
                    <div class="modal-header">
                        <h5 class="modal-title">WhatsApp Key</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="CancelWhatsappKeyModal();">
                            <i class="ti-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Instance ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="GridWhatsappInstanceId" name="WhatsappInstanceId"
                                   placeholder="Enter Instance ID" required
                                   style="border:1px solid #cbd5e1;border-radius:5px;min-height:42px;">
                        </div>
                        <div class="form-group">
                            <label>WhatsApp Key <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="GridWhatsappKey" name="WhatsappKey"
                                      placeholder="Enter WhatsApp Key" required rows="5"
                                      style="border:1px solid #cbd5e1;border-radius:5px;min-height:120px;resize:vertical;"></textarea>
                        </div>
                        <div id="WhatsappKeyAjaxResponse"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="CancelWhatsappKeyModal();">Close</button>
                        <button type="button" class="btn btn-primary" onclick="SaveWhatsappKey();">Save Key</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#record').DataTable({
                "searching": false,
                "processing": true,
                "serverSide": true,
                "responsive": true,
                "lengthMenu": [[25, 50, 100, 500, 1000, -1], [25, 50, 100, 500, 1000, 'All']],
                "pageLength": 25,
                "autoWidth": true,
                "ajax": {
                    "url": "<?= $path ?>extended/get-profile",
                    "type": "POST"
                }
            });
        });

    </script>
    <script>
        function AddProfile() {
            location.href = "<?=$path?>extended/add-profile";

        }

        function UpdateProfile(id) {
            location.href = "<?=$path?>extended/update-profile/" + id;

        }

        function ProfileDetail(id) {
            location.href = "<?=$path?>extended/extended_profile_detail/" + id;

        }

        function ApplyStatusSelectColor(selectEl) {
            var $select = $(selectEl);
            $select.removeClass('status-active status-inactive');
            if ($select.val() === 'active') {
                $select.addClass('status-active');
            } else {
                $select.addClass('status-inactive');
            }
        }

        function UpdateProfileStatus(uid, status) {
            var response = AjaxResponse(
                "extended/update_profile_status",
                "UID=" + uid + "&Status=" + encodeURIComponent(status)
            );
            if (response.status !== 'success') {
                alert(response.message || 'Failed to update Status');
                location.reload();
            }
        }

        function UpdateIntellisistAtlasStatus(uid, status) {
            var response = AjaxResponse(
                "extended/update_intellisist_atlas_status",
                "UID=" + uid + "&Status=" + encodeURIComponent(status)
            );
            if (response.status !== 'success') {
                alert(response.message || 'Failed to update Intellisist Atlas');
                location.reload();
            }
        }

        function UpdateWhatsappStatus(uid, selectEl) {
            var $select = $(selectEl);
            var status = $select.val();
            var previous = $select.attr('data-previous') || 'non_active';
            var key = $.trim($select.attr('data-key') || '');
            var instanceId = $.trim($select.attr('data-instance') || '');

            if (status === 'active') {
                // Open modal only when Instance ID or Key is missing
                if (instanceId === '' || key === '') {
                    OpenWhatsappKeyModal(uid, key, previous, instanceId);
                    return;
                }

                var activeResponse = AjaxResponse(
                    "extended/update_whatsapp_status",
                    "UID=" + uid + "&Status=active"
                );
                if (activeResponse.status === 'success') {
                    $select.attr('data-previous', 'active');
                    location.reload();
                } else {
                    alert(activeResponse.message || 'Failed to update WhatsApp status');
                    $select.val(previous);
                    ApplyStatusSelectColor($select[0]);
                }
                return;
            }

            var response = AjaxResponse(
                "extended/update_whatsapp_status",
                "UID=" + uid + "&Status=non_active"
            );
            if (response.status === 'success') {
                $select.attr('data-previous', 'non_active');
                location.reload();
            } else {
                alert(response.message || 'Failed to update WhatsApp status');
                $select.val(previous);
                ApplyStatusSelectColor($select[0]);
            }
        }

        function OpenWhatsappKeyModal(uid, key, previousStatus, instanceId) {
            $('#WhatsappProfileUID').val(uid);
            $('#GridWhatsappInstanceId').val(instanceId || '');
            $('#GridWhatsappKey').val(key || '');
            $('#WhatsappKeyAjaxResponse').html('');
            $('#WhatsappKeyModal').data('previous-status', previousStatus || 'active');
            $('#WhatsappKeyModal').modal({
                backdrop: 'static',
                keyboard: false
            });
            $('#WhatsappKeyModal').modal('show');
        }

        function CancelWhatsappKeyModal() {
            var uid = $('#WhatsappProfileUID').val();
            var previous = $('#WhatsappKeyModal').data('previous-status') || 'non_active';
            var $select = $('#WhatsappStatus_' + uid);
            if ($select.length) {
                $select.val(previous);
                ApplyStatusSelectColor($select[0]);
            }
            $('#WhatsappKeyModal').modal('hide');
        }

        function SaveWhatsappKey() {
            var uid = $('#WhatsappProfileUID').val();
            var instanceId = $.trim($('#GridWhatsappInstanceId').val());
            var key = $.trim($('#GridWhatsappKey').val());
            if (instanceId === '') {
                $("#WhatsappKeyAjaxResponse").html('<div class="alert alert-danger mb-4" style="margin: 10px;" role="alert"><strong>Error!</strong> Instance ID Required</div>');
                return false;
            }
            if (key === '') {
                $("#WhatsappKeyAjaxResponse").html('<div class="alert alert-danger mb-4" style="margin: 10px;" role="alert"><strong>Error!</strong> WhatsApp Key Required</div>');
                return false;
            }
            var response = AjaxResponse(
                "extended/update_whatsapp_key",
                "UID=" + uid + "&WhatsappInstanceId=" + encodeURIComponent(instanceId) + "&WhatsappKey=" + encodeURIComponent(key)
            );
            if (response.status === 'success') {
                $("#WhatsappKeyAjaxResponse").html('<div class="alert alert-success mb-4" style="margin: 10px;" role="alert"><strong>Success!</strong> ' + response.message + '</div>');
                setTimeout(function () {
                    $('#WhatsappKeyModal').modal('hide');
                    location.reload();
                }, 800);
            } else {
                $("#WhatsappKeyAjaxResponse").html('<div class="alert alert-danger mb-4" style="margin: 10px;" role="alert"><strong>Error!</strong> ' + response.message + '</div>');
            }
        }

        function SearchFilterFormSubmit(parent) {

            var data = $("form#" + parent).serialize();
            var rslt = AjaxResponse('extended/search_filter', data);
            if (rslt.status == 'success') {
                $("#AllExtendedFilterForm form #FilterResponse").html(rslt.message);
                location.reload();
            }
        }

        function ClearAllFilter(Session) {
            var rslt = AjaxResponse('home/clear_session', 'SessionName=' + Session);
            if (rslt.status == 'success') {
                $("#AllExtendedFilterForm form #FilterResponse").html(rslt.message);
                location.reload();
            }
        }

        function DeleteProfile(id) {
            if (confirm("Are you Sure You want to Delete this Permanently ?")) {
                response = AjaxResponse("extended/delete_profile", "id=" + id);
                if (response.status == 'success') {
                    $("#Response").html('<div class="alert alert-success mb-4" style="margin: 10px;" role="alert"> <strong>Deleted Successfully!</strong>  </div>')
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                } else {
                    $("#delResponse").html('<div class="alert alert-danger mb-4" style="margin: 10px;" role="alert"> <strong>Error! Not Deleted</strong>  </div>')
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                }

            }
        }
    </script>
    <script src="<?= $template ?>vendors/select2/js/select2.min.js"></script>
    <script src="<?= $template ?>vendors/dataTable/datatables.min.js"></script>
    <script src="<?= $template ?>assets/js/examples/datatable.js"></script>
    <script src="<?= $template ?>vendors/prism/prism.js"></script>
