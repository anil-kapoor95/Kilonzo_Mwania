<?php
$months = _pj__('months', true);
$days = _pj__('days', true);
?>
if (jQuery_1_8_2.datagrid !== undefined) {
	jQuery_1_8_2.extend(jQuery_1_8_2.datagrid.messages, {
		empty_result: "<?php _pj__('gridEmptyResult'); ?>",
		choose_action: "<?php _pj__('gridChooseAction'); ?>",
		goto_page: "<?php _pj__('gridGotoPage'); ?>",
		total_items: "<?php _pj__('gridTotalItems'); ?>",
		items_per_page: "<?php _pj__('gridItemsPerPage'); ?>",
		prev_page: "<?php _pj__('gridPrevPage'); ?>",
		prev: "<?php _pj__('gridPrev'); ?>",
		next_page: "<?php _pj__('gridNextPage'); ?>",
		next: "<?php _pj__('gridNext'); ?>",
		month_names: ['<?php echo $months[1]; ?>', '<?php echo $months[2]; ?>', '<?php echo $months[3]; ?>', '<?php echo $months[4]; ?>', '<?php echo $months[5]; ?>', '<?php echo $months[6]; ?>', '<?php echo $months[7]; ?>', '<?php echo $months[8]; ?>', '<?php echo $months[9]; ?>', '<?php echo $months[10]; ?>', '<?php echo $months[11]; ?>', '<?php echo $months[12]; ?>'],
		day_names: ['<?php echo $days[1]; ?>', '<?php echo $days[2]; ?>', '<?php echo $days[3]; ?>', '<?php echo $days[4]; ?>', '<?php echo $days[5]; ?>', '<?php echo $days[6]; ?>', '<?php echo $days[0]; ?>'],
		delete_title: "<?php _pj__('gridDeleteConfirmation'); ?>",
		delete_text: "<?php _pj__('gridConfirmationTitle'); ?>",
		action_title: "<?php _pj__('gridActionTitle'); ?>",
		btn_ok: "<?php _pj__('gridBtnOk'); ?>",
		btn_cancel: "<?php _pj__('gridBtnCancel'); ?>",
		btn_delete: "<?php _pj__('gridBtnDelete'); ?>"
	});
}

if (jQuery_1_8_2.multilang !== undefined) {
	jQuery_1_8_2.extend(jQuery_1_8_2.multilang.messages, {
		tooltip: "<?php _pj__('multilangTooltip'); ?>"
	});
}