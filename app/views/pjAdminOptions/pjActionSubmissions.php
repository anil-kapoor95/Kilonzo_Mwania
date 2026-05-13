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
	include_once PJ_VIEWS_PATH . 'pjLayouts/elements/optmenu.php';
	
	pjUtil::printNotice(_pj__('infoSubmissionsTitle', true), _pj__('infoSubmissionsBody', true));
	
	if (isset($tpl['arr']))
	{
		if (is_array($tpl['arr']))
		{
			$count = count($tpl['arr']);
			if ($count > 0)
			{
				?>
				<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post" class="form pj-form" id="frmOptions">
					<input type="hidden" name="options_update" value="1" />
					<input type="hidden" name="next_action" value="pjActionSubmissions" />
					<table class="pj-table" cellpadding="0" cellspacing="0" style="width: 100%">
						<thead>
							<tr>
								<th><?php _pj__('lblOption'); ?></th>
								<th colspan="2"><?php _pj__('lblValue'); ?></th>
							</tr>
						</thead>
						<tbody>
	
				<?php
				for ($i = 0; $i < $count; $i++)
				{
					if ($tpl['arr'][$i]['tab_id'] != 2 || (int) $tpl['arr'][$i]['is_visible'] === 0) continue;
					?>
					<tr class="pj-table-row-odd">
						<td><?php _pj__('opt_' . $tpl['arr'][$i]['key']); ?></td>
						<td class="tblError" colspan="2">
							<?php
							switch ($tpl['arr'][$i]['type'])
							{
								case 'string':
									switch ($tpl['arr'][$i]['key'])
									{
										case 'o_paypal_address':
											?>
											<span class="pj-form-field-custom pj-form-field-custom-before">
												<span class="pj-form-field-before"><abbr class="pj-form-field-icon-email"></abbr></span>
												<input type="text" name="value-<?php echo $tpl['arr'][$i]['type']; ?>-<?php echo $tpl['arr'][$i]['key']; ?>" class="pj-form-field w200 email" value="<?php echo pjSanitize::html($tpl['arr'][$i]['value']); ?>" />
											</span>
											<?php
											break;
										default:
										    ?><input type="text" name="value-<?php echo $tpl['arr'][$i]['type']; ?>-<?php echo $tpl['arr'][$i]['key']; ?>" class="pj-form-field w200" value="<?php echo pjSanitize::html($tpl['arr'][$i]['value']); ?>" /><?php
									}
									break;
								case 'text':
								    ?><textarea name="value-<?php echo $tpl['arr'][$i]['type']; ?>-<?php echo $tpl['arr'][$i]['key']; ?>" class="pj-form-field" style="width: 400px; height: 80px;"><?php echo pjSanitize::html($tpl['arr'][$i]['value']); ?></textarea><?php
									break;
								case 'int':
								    ?><input type="text" name="value-<?php echo $tpl['arr'][$i]['type']; ?>-<?php echo $tpl['arr'][$i]['key']; ?>" class="pj-form-field field-int w60 digits" value="<?php echo pjSanitize::html($tpl['arr'][$i]['value']); ?>" /><?php
									break;
								case 'float':
								    ?><input type="text" name="value-<?php echo $tpl['arr'][$i]['type']; ?>-<?php echo $tpl['arr'][$i]['key']; ?>" class="pj-form-field field-float w60 number" value="<?php echo pjSanitize::html($tpl['arr'][$i]['value']); ?>" /><?php
									break;
								case 'enum':
									?><select name="value-<?php echo $tpl['arr'][$i]['type']; ?>-<?php echo $tpl['arr'][$i]['key']; ?>" class="pj-form-field">
									<?php
									$default = explode("::", $tpl['arr'][$i]['value']);
									$enum = explode("|", $default[0]);
									
									$enumLabels = array();
									if (!empty($tpl['arr'][$i]['label']) && strpos($tpl['arr'][$i]['label'], "|") !== false)
									{
										$enumLabels = explode("|", $tpl['arr'][$i]['label']);
									}
									
									foreach ($enum as $k => $el)
									{
										if ($default[1] == $el)
										{
											?><option value="<?php echo $default[0].'::'.$el; ?>" selected="selected"><?php echo array_key_exists($k, $enumLabels) ? stripslashes($enumLabels[$k]) : stripslashes($el); ?></option><?php
										} else {
											?><option value="<?php echo $default[0].'::'.$el; ?>"><?php echo array_key_exists($k, $enumLabels) ? stripslashes($enumLabels[$k]) : stripslashes($el); ?></option><?php
										}
									}
									?>
									</select>
									<?php
									break;
							}
							?>
						</td>
					</tr>
					<?php
				}
				?>
				<tr class="pj-table-row-odd">
					<td colspan="3"><?php _pj__('opt_period_note'); ?></td>
				</tr>
				<tr class="pj-table-row-even">
					<td class="bold"><?php _pj__('job_payment_period'); ?></td>
					<td class="bold" colspan="2"><?php _pj__('job_payment_price'); ?></td>
				</tr>
				<?php
				foreach ($tpl['period_arr'] as $period)
				{
					?>
					<tr>
						<td class="tblError">
							<span class="inline_block">
								<input type="text" name="days[<?php echo $period['id']; ?>]" class="pj-form-field align_right w50 digits required" value="<?php echo $period['days']; ?>" /> <?php _pj__('lblDays'); ?>
							</span>
						</td>
						<td class="tblError">
							<span class="pj-form-field-custom pj-form-field-custom-before inline_block">
								<span class="pj-form-field-before"><abbr class="pj-form-field-icon-text"><?php echo pjUtil::formatCurrencySign(NULL, $tpl['option_arr']['o_currency'], ""); ?></abbr></span>
								<input type="text" name="price[<?php echo $period['id']; ?>]" class="pj-form-field align_right w70 number required" value="<?php echo $period['price']; ?>" />
							</span>
						</td>
						<td class="w30"><a class="pj-table-icon-delete btnDeletePeriod" data-id="<?php echo $period['id']; ?>" href="#"></a></td>
					</tr>
					<?php
				}
				?>
						</tbody>
					</table>
					<p>
						<input type="submit" value="<?php _pj__('btnSave'); ?>" class="pj-button" />
						<input type="button" value="<?php _pj__('btnAddPeriod'); ?>" class="pj-button btnAddPeriod" />
					</p>
				</form>
				
				<table id="tblPeriodClone" style="display: none">
					<tbody>
						<tr>
							<td class="tblError">
								<span class="inline_block">
									<input type="text" name="days[{INDEX}]" class="pj-form-field align_right w50 digits required" /> <?php _pj__('lblDays'); ?>
								</span>
							</td>
							<td class="tblError">
								<span class="pj-form-field-custom pj-form-field-custom-before inline-block">
									<span class="pj-form-field-before"><abbr class="pj-form-field-icon-text"><?php echo pjUtil::formatCurrencySign(NULL, $tpl['option_arr']['o_currency'], ""); ?></abbr></span>
									<input type="text" name="price[{INDEX}]" class="pj-form-field align_right w70 number required" />
								</span>
							</td>
							<td class="w30"><a class="pj-table-icon-delete btnRemovePeriod" href="#"></a></td>
						</tr>
					</tbody>
				</table>
				
				<div id="dialogDeletePeriod" style="display: none" title="<?php _pj__('jl_delete_confirmation_title');?>"><?php _pj__('jl_delete_period_confirmation');?></div>
				<?php
			}
		}
	}
	?>
	<script type="text/javascript">
	var myLabel = myLabel || {};
	myLabel.btn_delete = "<?php _pj__('btnDelete'); ?>";
	myLabel.btn_cancel = "<?php _pj__('btnCancel'); ?>";
	myLabel.email_invalid = "<?php _pj__('jl_email_invalid'); ?>";
	</script>
	<?php
}
?>