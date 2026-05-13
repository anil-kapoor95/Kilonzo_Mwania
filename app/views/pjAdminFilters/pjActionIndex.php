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
	?>
	<?php include_once PJ_VIEWS_PATH . 'pjLayouts/elements/optmenu.php'; ?>
	<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get" class="float_left">
		<input type="hidden" name="controller" value="pjAdminFilters" />
		<input type="hidden" name="action" value="pjActionCreate" />
		<input type="submit" class="pj-button" value="<?php _pj__('btnAddFilter'); ?>" />
		<p>&nbsp;</p>
	</form>
	
	<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get" class="float_right">
		<input type="hidden" name="controller" value="pjAdminFilters" />
		<input type="hidden" name="action" value="pjActionIndex" />
		<p>
			<select id="filter_by_type" name="type" class="pj-form-field w300">
				<option value="">-- <?php _pj__('lblAllTypes');?> --</option>
				<?php
				foreach(_pj__('filter_types', true) as $k => $v)
				{
					?><option value="<?php echo $k;?>"<?php echo isset($_GET['type']) ? ($_GET['type'] == $k ? ' selected="selected"' : NULL) : NULL;?>><?php echo $v;?></option><?php
				} 
				?>
			</select>
		</p>
	</form>
	<div class="clear_both"></div>
	
	<div id="grid"></div>
	<script type="text/javascript">
	var pjGrid = pjGrid || {};
	
	pjGrid.queryString = "";
	<?php
	if (isset($_GET['type']) && $_GET['type'] != '')
	{
		?>pjGrid.queryString += "&type=<?php echo $_GET['type']; ?>";<?php
	}
	?>
	var myLabel = myLabel || {};
	myLabel.filter_type = "<?php _pj__('lblFilterType'); ?>";
	myLabel.filter_name = "<?php _pj__('lblFilterName'); ?>";
	myLabel.order = "<?php _pj__('lblOrder'); ?>";
	myLabel.status = "<?php _pj__('lblStatus'); ?>";
	myLabel.active = "<?php _pj__('lblActive'); ?>";
	myLabel.inactive = "<?php _pj__('lblInactive'); ?>";
	myLabel.delete_confirmation = "<?php _pj__('lblDeleteConfirmation'); ?>";
	myLabel.delete_selected = "<?php _pj__('lblDeleteSelected'); ?>";
	</script>
	<?php
}
?>