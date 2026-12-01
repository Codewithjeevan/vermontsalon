<input type="hidden" value="<?php echo lang('The_date_field_is_required');?>" id="The_date_field_is_required">
<link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/report.css">
<?php
    $outlet_info = !empty($outlet_id) ? getOutletInfoById($outlet_id) : null;
    $branch_name = $outlet_info ? $outlet_info->outlet_name : 'ALL BRANCHES';
    $report_heading = lang('accountent_sales_report') . ' (' . $branch_name . ')';
    $report_columns = [
        'total_payable' => [lang('total_bill_amt')],
        'total_discount_amount' => [lang('discount_amount')],
        'total_groupon_amount' => ['Total Groupon Amt'],
        'total_cash_amount' => ['Total Cash Amt'],
        'total_card_amount' => ['Total Card Amt'],
        'no_vat_sub_total' => ['0% VAT Amount', 'Service'],
        'sub_total' => ['5% Amount Service', 'Tax Excld'],
        'total_vat' => [lang('vat_amount')],
    ];
?>
<style>
    .dataTable thead tr th:last-child,
    .dataTable tbody tr td:last-child
    {
        text-align: center !important;
    }
    .accountant-sales-report .bottom-line td {
        font-weight: 600 !important;
    }
</style>
<div class="main-content-wrapper accountant-sales-report">

    <section class="content-header">
        <div class="row justify-content-between">
            <div class="col-6 p-0">
                <h3 class="top-left-header mt-2">Audit Sales Report</h3>
            </div>
            <?php $this->view('updater/breadcrumb', ['firstSection'=> lang('report'), 'secondSection'=> 'Audit Sales Report'])?>
        </div>
    </section>


    <div class="box-wrapper">
        <!-- Report Header Start -->
        <div class="report_header">
            <h3 class="company_name">
                <?php echo escape_output($report_heading); ?>
            </h3>
            <?php if(isset($start_date) && $start_date != '' && $start_date != '1970-01-01' || isset($end_date) && $end_date != '' && $end_date != '1970-01-01'){ ?>
            <h5 class="outlet_info">
                <strong><?php echo lang('date');?>:</strong>
                <?php
                    if(!empty($start_date) && $start_date != '1970-01-01') {
                        echo dateFormat($start_date);
                    }
                    if((isset($start_date) && isset($end_date)) && ($start_date != '1970-01-01' && $end_date != '1970-01-01')){
                        echo ' - ';
                    }
                    if(!empty($end_date) && $end_date != '1970-01-01') {
                        echo dateFormat($end_date);
                    }
                ?>
            </h5>
            <?php } ?>
            <h5 class="outlet_info">
                <?php if(isset($report_generate_time) && $report_generate_time){
                    echo $report_generate_time;
                } ?>
            </h5>
        </div>
        <!-- Report Header End -->
        <div class="export_report_header d-none">
            <div><?php echo escape_output($report_heading); ?></div>
        </div>
        <div class="table-box">
            <!-- /.box-header -->
            <div class="table-responsive">
            <input type="hidden" class="datatable_name" data-filter="yes" data-title="<?php echo escape_output($report_heading); ?>" data-id_name="datatable">
                <table id="datatable" class="table table-bordered table-striped" data-report-header=".report_header" data-export-header=".export_report_header" data-export-orientation="landscape">
                    <thead>
                        <tr>
                            <th><?php echo lang('date'); ?></th>
                            <?php foreach ($report_columns as $heading_lines): ?>
                                <th class="text-center"><?php echo implode('<br>', array_map('escape_output', $heading_lines)); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totals = array_fill_keys(array_keys($report_columns), 0);

                        if (isset($saleReport)):
                            foreach ($saleReport as $value):
                        ?>
                            <tr>
                                <td><?= date('d-m-Y', strtotime($value->sale_date)) ?></td>
                                <?php foreach ($report_columns as $field => $heading_lines):
                                    $amt = (float)($value->$field ?? 0);
                                    $totals[$field] += $amt;
                                ?>
                                    <td class="text-center"><?= getAmtCustom($amt) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php 
                            endforeach;
                        endif;
                        ?>
                            <tr class="bottom-line">
                                <td class="text-right"><?php echo lang('total'); ?></td>
                                <?php foreach ($totals as $amt): ?>
                                    <td class="text-center"><?= getAmtCustom($amt) ?></td>
                                <?php endforeach; ?>
                            </tr> 
                        </tbody>

                </table>
            </div>
            <!-- /.box-body -->
        </div>
    </div>
</div>


<div class="filter-overlay"></div>
<div id="product-filter" class="filter-modal">
    <div class="filter-modal-body">
        <header>
                <h3 class="filter-modal-title"><span><?php echo lang('FilterOptions'); ?></span></h3>
                <button type="button" class="close-filter-modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <i data-feather="x"></i>
                    </span>
                </button>
        </header>
        <?php echo form_open(base_url() . 'Report/combinedSummaryReport', $arrayName = array('id' => 'saleReport')) ?>
        <div class="row">
            <div class="col-sm-12 col-md-6 mb-2">
                <div class="form-group">
                    <input  autocomplete="off" type="text" name="startDate" id="startDate" readonly class="form-control customDatepicker" placeholder="<?php echo lang('start_date'); ?>" value="<?php echo set_value('startDate'); ?>">
                </div>
                <div class="alert alert-error error-msg startDate_err_msg_contnr ">
                    <p id="startDate_err_msg"></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 mb-2">
                <div class="form-group">
                    <input  autocomplete="off" type="text" id="endDate" name="endDate" readonly class="form-control customDatepicker" placeholder="<?php echo lang('end_date'); ?>" value="<?php echo set_value('endDate'); ?>">
                </div>
                <div class="alert alert-error error-msg endDate_err_msg_contnr ">
                    <p id="endDate_err_msg"></p>
                </div>
            </div>
            <?php
                if(isLMni()):
            ?>
            <div class="col-sm-12 col-md-6 mb-2">
                <div class="form-group">
                    <select  class="form-control select2 ir_w_100" id="outlet_id" name="outlet_id">
                        <?php
                            $role = $this->session->userdata('role');
                            if($role == '1'){
                        ?>
                        <option value=""><?php echo lang('select_outlet') ?></option>
                        <?php } ?>
                        <?php
                        $outlets = getOutletsForReport();
                        foreach ($outlets as $value):
                            ?>
                            <option <?= set_select('outlet_id',$value->id)?>  value="<?php echo escape_output($value->id) ?>"><?php echo escape_output($value->outlet_name) ?></option>
                            <?php
                        endforeach;
                        ?>
                    </select>
                </div>
            </div>
            <?php
                endif;
            ?> 
            <div class="clear-fix"></div>
            <div class="col-12 mb-2">
                <button type="submit" name="submit" value="submit" class="new-btn saleReport">
                    <iconify-icon icon="solar:hourglass-broken" width="22"></iconify-icon>
                    <?php echo lang('submit'); ?>
                </button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>




<?php $this->view('updater/reuseJs_w_pagination'); ?>
<script src="<?php echo base_url();?>frequent_changing/js/report-js/master_report_validation.js"></script>
