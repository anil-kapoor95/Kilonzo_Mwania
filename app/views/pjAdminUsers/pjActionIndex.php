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
	
	pjUtil::printNotice(_pj__('infoUsersTitle', true), _pj__('infoUsersDesc', true));
	?>
	
	<div class="b10">
		<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get" class="float_left pj-form r10">
				<input type="hidden" name="controller" value="pjAdminUsers" />
				<input type="hidden" name="action" value="pjActionCreate" />
				<input type="submit" class="pj-button" value="<?php _pj__('btnAddUser'); ?>" />
			</form>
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
	pjGrid.jsDateFormat = "<?php echo pjUtil::jsDateFormat($tpl['option_arr']['o_date_format']); ?>";
	pjGrid.currentUserId = <?php echo (int) $_SESSION[$controller->defaultUser]['id']; ?>;
	var myLabel = myLabel || {};
	myLabel.name = "<?php _pj__('lblName'); ?>";
	myLabel.email = "<?php _pj__('email'); ?>";
	myLabel.created = "<?php _pj__('lblUserCreated'); ?>";
	myLabel.role = "<?php _pj__('lblRole'); ?>";
	myLabel.confirmed = "<?php _pj__('lblIsActive'); ?>";
	myLabel.revert_status = "<?php _pj__('revert_status'); ?>";
	myLabel.exported = "<?php _pj__('lblExport'); ?>";
	myLabel.active = "<?php echo $u_statarr['T']; ?>";
	myLabel.inactive = "<?php echo $u_statarr['F']; ?>";
	myLabel.delete_selected = "<?php _pj__('vr_delete_selected'); ?>";
	myLabel.delete_confirmation = "<?php _pj__('vr_delete_confirmation'); ?>";
	myLabel.status = "<?php _pj__('lblStatus'); ?>";
	</script>
	<?php
}
?>