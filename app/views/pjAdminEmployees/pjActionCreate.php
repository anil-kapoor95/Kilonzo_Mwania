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
	
	pjUtil::printNotice(_pj__('infoAddEmployeeTitle', true), _pj__('infoAddEmployeeDesc', true));
	?>
	
	<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminEmployees&amp;action=pjActionCreate" method="post" id="frmCreateEmployee" class="form pj-form" autocomplete="off" enctype="multipart/form-data">
		<input type="hidden" name="employee_create" value="1" />
		<p>
			<label class="title"><?php _pj__('email'); ?></label>
			<span class="pj-form-field-custom pj-form-field-custom-before">
				<span class="pj-form-field-before"><abbr class="pj-form-field-icon-email"></abbr></span>
				<input type="text" name="email" id="email" class="pj-form-field required email w200" />
			</span>
		</p>
		<p>
			<label class="title"><?php _pj__('pass'); ?></label>
			<span class="pj-form-field-custom pj-form-field-custom-before">
				<span class="pj-form-field-before"><abbr class="pj-form-field-icon-password"></abbr></span>
				<input type="text" name="password" id="password" class="pj-form-field required w200" />
			</span>
		</p>
		<p>
			<label class="title"><?php _pj__('lblFirstName'); ?></label>
			<span class="inline_block">
				<input type="text" name="fname" id="fname" class="pj-form-field w250 required" />
			</span>
		</p>
		<p>
			<label class="title"><?php _pj__('lblLastName'); ?></label>
			<span class="inline_block">
				<input type="text" name="lname" id="lname" class="pj-form-field w250 required" />
			</span>
		</p>
		<p>
			<label class="title"><?php _pj__('lblPhone'); ?></label>
			<span class="pj-form-field-custom pj-form-field-custom-before">
				<span class="pj-form-field-before"><abbr class="pj-form-field-icon-phone"></abbr></span>
				<input type="text" name="phone" id="phone" class="pj-form-field w150" placeholder="(123) 456-7890" value="" />
			</span>
		</p>
		<p>
			<label class="title"><?php _pj__('lblLinkedin'); ?></label>
			<span class="inline_block">
				<input type="text" name="linkedin" id="linkedin" class="pj-form-field w250" />
			</span>
		</p>
		<p>
			<label class="title"><?php _pj__('lblCV'); ?></label>
			<span class="inline_block">
				<input type="file" name="cv" id="cv" class="pj-form-field w250" />
			</span>
		</p>
		<p>
			<label class="title"><?php _pj__('lblStatus'); ?></label>
			<span class="inline_block">
				<select name="status" id="status" class="pj-form-field required">
					<option value="">-- <?php _pj__('lblChoose'); ?>--</option>
					<?php
					foreach (_pj__('employee_statarr', true) as $k => $v)
					{
						?><option value="<?php echo $k; ?>"><?php echo $v; ?></option><?php
					}
					?>
				</select>
			</span>
		</p>
		<p>
			<label class="title">&nbsp;</label>
			<input type="submit" value="<?php _pj__('btnSave'); ?>" class="pj-button" />
			<input type="button" value="<?php _pj__('btnCancel'); ?>" class="pj-button" onclick="window.location.href='<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminEmployees&action=pjActionIndex';" />
		</p>
	</form>
	
	<script type="text/javascript">
		var myLabel = myLabel || {};
		myLabel.field_required = "<?php _pj__('jl_field_required'); ?>";
		myLabel.email_invalid = "<?php _pj__('jl_email_invalid'); ?>";
		myLabel.email_taken = "<?php _pj__('jl_email_taken'); ?>";
		myLabel.file_allowed = "<?php _pj__('jl_file_allowed'); ?>";
	</script>
	<?php
}
?>