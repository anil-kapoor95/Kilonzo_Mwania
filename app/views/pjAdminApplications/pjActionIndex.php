<?php
if (isset($tpl['status']))
{
	$status = _pj__('status', true);
	switch ($tpl['status'])
	{
		case 2:
			pjUtil::printNotice(NULL, $status[2]);
			break;
	}
} else {
	if (isset($_GET['err']))
	{
		$titles = _pj__('error_titles', true);
		$bodies = _pj__('error_bodies', true);
		pjUtil::printNotice(@$titles[$_GET['err']], @$bodies[$_GET['err']]);
	}
	$u_statarr = _pj__('u_statarr', true);
	
	pjUtil::printNotice(_pj__('infoApplicationsTitle', true), _pj__('infoApplicationsDesc', true));
	?>
	
	<div class="b10">
		<form action="" method="get" class="float_left pj-form frm-filter">
			<input type="text" name="q" class="pj-form-field pj-form-field-search w150" placeholder="<?php _pj__('btnSearch'); ?>" />
		</form>
		<?php
		$filter = _pj__('app_filter', true);
		?>
		<div class="float_right t5">
			<a href="#" class="pj-button btn-all"><?php _pj__('lblAll');?></a>
			<a href="#" class="pj-button btn-filter btn-status" data-column="status" data-value="N"><?php echo $filter['N']; ?></a>
			<a href="#" class="pj-button btn-filter btn-status" data-column="status" data-value="T"><?php echo $filter['T']; ?></a>
			<a href="#" class="pj-button btn-filter btn-status" data-column="status" data-value="F"><?php echo $filter['F']; ?></a>
		</div>
		<br class="clear_both" />
	</div>

	<div id="grid"></div>
	<script type="text/javascript">
	var pjGrid = pjGrid || {};
	pjGrid.jsDateFormat = "<?php echo pjUtil::jsDateFormat($tpl['option_arr']['o_date_format']); ?>";
	pjGrid.isEmployer = "<?php echo $controller->isEmployer() ? 'true' : 'false'; ?>";
	pjGrid.queryString = "";
	<?php
	if(isset($_GET['job_id']) && (int) $_GET['job_id'] > 0 )
	{ 
		?>
		pjGrid.job_id = "<?php echo (int) $_GET['job_id'];?>";
		pjGrid.queryString += "&job_id=<?php echo $_GET['job_id']; ?>";
		<?php
	} 
	if (isset($_GET['employer_id']) && (int) $_GET['employer_id'] > 0 && !$controller->isEmployer())
	{
		?>pjGrid.queryString += "&employer_id=<?php echo (int) $_GET['employer_id']; ?>";<?php
	}
	?>
	var myLabel = myLabel || {};
	
	myLabel.appliedjob = "<?php _pj__('lblAppliedJob'); ?>";
	myLabel.name = "<?php _pj__('lblName'); ?>";
	myLabel.email = "<?php _pj__('email'); ?>";
	myLabel.created = "<?php _pj__('lblCreated'); ?>";
	myLabel.revert_status = "<?php _pj__('revert_status'); ?>";
	myLabel.exported = "<?php _pj__('lblExport'); ?>";
	myLabel.new = "<?php echo $filter['N']; ?>";
	myLabel.approved = "<?php echo $filter['T']; ?>";
	myLabel.rejected = "<?php echo $filter['F']; ?>";
	myLabel.delete_confirmation = "<?php _pj__('lblDeleteConfirmation'); ?>";
	myLabel.delete_selected = "<?php _pj__('lblDeleteSelected'); ?>";
	myLabel.status = "<?php _pj__('lblStatus'); ?>";
	</script>
	<?php
}
?>