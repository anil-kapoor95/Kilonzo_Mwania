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
	
	pjUtil::printNotice(_pj__('infoEmployeesTitle', true), _pj__('infoEmployeesDesc', true));
	?>
	<div class="b10">
		<?php
		if($controller->isAdmin())
		{
			?>
			<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get" class="float_left pj-form r10">
				<input type="hidden" name="controller" value="pjAdminEmployees" />
				<input type="hidden" name="action" value="pjActionCreate" />
				<input type="submit" class="pj-button" value="+ <?php _pj__('lblAddEmployee'); ?>" />
			</form>
			<?php
		} 
		?>
		<form action="" method="get" class="float_left pj-form frm-filter">
			<input type="text" name="q" class="pj-form-field pj-form-field-search w150" placeholder="<?php _pj__('btnSearch'); ?>" />
		</form>
		<?php
		$filter = _pj__('filter', true);
		?>
		<div class="float_right t5">
			<a href="#" class="pj-button btn-all"><?php _pj__('lblAll');?></a>
			<a href="#" class="pj-button btn-filter btn-status" data-column="status" data-value="T"><?php echo $filter['active']; ?></a>
			<a href="#" class="pj-button btn-filter btn-status" data-column="status" data-value="F"><?php echo $filter['inactive']; ?></a>
		</div>
		<br class="clear_both" />
	</div>

	<div id="grid"></div>
	<script type="text/javascript">
	var pjGrid = pjGrid || {};
	pjGrid.isEmployer = "<?php echo $controller->isEmployer() ? 'true' : 'false'; ?>";
	var myLabel = myLabel || {};
	myLabel.fname = "<?php _pj__('lblFirstName'); ?>";
	myLabel.lname = "<?php _pj__('lblLastName'); ?>";
	myLabel.email = "<?php _pj__('email'); ?>";
	myLabel.revert_status = "<?php _pj__('revert_status'); ?>";
	myLabel.exported = "<?php _pj__('lblExport'); ?>";
	myLabel.active = "<?php _pj__('lblActive'); ?>";
	myLabel.inactive = "<?php _pj__('lblInactive'); ?>";
	myLabel.delete_confirmation = "<?php _pj__('lblDeleteConfirmation'); ?>";
	myLabel.delete_selected = "<?php _pj__('lblDeleteSelected'); ?>";
	myLabel.status = "<?php _pj__('lblStatus'); ?>";
	</script>
	<?php
}
?>