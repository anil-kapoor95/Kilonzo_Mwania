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
	?>
	<div class="ui-tabs ui-widget ui-widget-content ui-corner-all b10">
		<ul class="ui-tabs-nav ui-helper-reset ui-helper-clearfix ui-widget-header ui-corner-all">
			<li class="ui-state-default ui-corner-top ui-tabs-active ui-state-active"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminEmployers&amp;action=pjActionProfile"><?php _pj__('menuProfile'); ?></a></li>
		</ul>
	</div>
	
	<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminEmployers&amp;action=pjActionProfile" method="post" id="frmUpdateProfile" class="form pj-form" enctype="multipart/form-data">
		<input type="hidden" name="profile_update" value="1" />
		<input type="hidden" name="id" value="<?php echo $tpl['arr']['id']; ?>" />
		<?php if ((int) $tpl['option_arr']['o_multi_lang'] === 1 && count($tpl['lp_arr']) > 1) : ?>
		<div class="multilang"></div>
		<?php endif;?>
		<div class="clear_both">
			
			<p>
				<label class="title"><?php _pj__('lblCompanyName'); ?></label>
				<span class="inline_block">
					<input type="text" name="company_name" id="company_name" value="<?php echo pjSanitize::html($tpl['arr']['company_name']); ?>" class="pj-form-field w300 required" />
				</span>
			</p>
			<p>
				<label class="title"><?php _pj__('lblContactName'); ?></label>
				<span class="inline_block">
					<input type="text" name="contact_name" id="contact_name" value="<?php echo pjSanitize::html($tpl['arr']['contact_name']); ?>" class="pj-form-field w300" />
				</span>
			</p>
			<p>
				<label class="title"><?php _pj__('lblWebsite'); ?></label>
				<span class="inline_block">
					<span class="pj-form-field-before"><abbr class="pj-form-field-icon-url"></abbr></span>
				<input type="text" name="url" id="url" class="pj-form-field w300 url" value="<?php echo pjSanitize::html($tpl['arr']['url']); ?>" placeholder="http://www.domain.com" value="" />
				</span>
			</p>
			<p>
				<label class="title"><?php _pj__('lblPhone'); ?></label>
				<span class="pj-form-field-custom pj-form-field-custom-before">
					<span class="pj-form-field-before"><abbr class="pj-form-field-icon-phone"></abbr></span>
					<input type="text" name="phone" id="phone" class="pj-form-field w150" placeholder="(123) 456-7890" value="<?php echo pjSanitize::html($tpl['arr']['phone']); ?>" />
				</span>
			</p>
			<p>
				<label class="title"><?php _pj__('email'); ?></label>
				<span class="pj-form-field-custom pj-form-field-custom-before">
					<span class="pj-form-field-before"><abbr class="pj-form-field-icon-email"></abbr></span>
					<input type="text" name="email" id="email" class="pj-form-field required email w200" value="<?php echo pjSanitize::html($tpl['arr']['email']); ?>" />
				</span>
			</p>
			<p>
				<label class="title"><?php _pj__('pass'); ?></label>
				<span class="pj-form-field-custom pj-form-field-custom-before">
					<span class="pj-form-field-before"><abbr class="pj-form-field-icon-password"></abbr></span>
					<input type="text" name="password" id="password" class="pj-form-field required w200" value="<?php echo pjSanitize::html($tpl['arr']['password']); ?>" />
				</span>
			</p>
			<?php
			foreach ($tpl['lp_arr'] as $v)
			{
				?>
				<p class="pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 0 ? 'none' : NULL; ?>">
					<label class="title"><?php _pj__('lblDescription'); ?></label>
					<textarea name="i18n[<?php echo $v['id']; ?>][description]" class="pj-form-field w500 h200<?php echo (int) $v['is_default'] === 0 ? NULL : ' required'; ?>"><?php echo pjSanitize::html(@$tpl['arr']['i18n'][$v['id']]['description']); ?></textarea>
					<?php if ((int) $tpl['option_arr']['o_multi_lang'] === 1 && count($tpl['lp_arr']) > 1) : ?>
					<span class="pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="" /></span>
					<?php endif;?>
				</p>
				<?php
			} 
			?>
			<p>
				<label class="title"><?php _pj__('lblLogo'); ?></label>
				<span class="inline_block">
					<input type="file" name="company_logo" id="company_logo" class="pj-form-field" />
				</span>
			</p>
			<?php
			
			if(!empty($tpl['arr']['thumb']))
			{
				$thumb_path = PJ_INSTALL_PATH . $tpl['arr']['thumb'];
				$thumb_url = PJ_INSTALL_URL . $tpl['arr']['thumb'];
				if(file_exists($thumb_path))
				{
					?>
					<p id="logo_container">
						<label class="title">&nbsp;</label>
						<span class="inline_block">
							<img class="company-logo" src="<?php echo $thumb_url; ?>" />
							<a href="javascript:void(0);" class="icon delete-logo" rev="<?php echo $tpl['arr']['id']?>"><?php echo strtolower(_pj__('lnkDelete', true));?></a>
						</span>
					</p>
					<?php
				}
			}
			 
			?>
			<p>
				<label class="title"><?php _pj__('lblStatus'); ?></label>
				<span class="inline_block">
					<label class="content"><?php $statarr = _pj__('employer_statarr', true); echo $statarr[$tpl['arr']['status']];?></label>
				</span>
			</p>
			
			<p>
				<label class="title">&nbsp;</label>
				<input type="submit" value="<?php _pj__('btnSave'); ?>" class="pj-button" />
			</p>
		</div>
	</form>
	<div id="dialogDeleteLogo" title="<?php _pj__('lblDeleteLogoTitle'); ?>" style="display:none">
		<p><?php _pj__('lblDeleteLogoBody'); ?></p>
	</div>
	<script type="text/javascript">
		var myLabel = myLabel || {};
		myLabel.email_taken = "<?php _pj__('jl_email_taken'); ?>";
		
		(function ($) {
			$(function() {
				$(".multilang").multilang({
					langs: <?php echo $tpl['locale_str']; ?>,
					flagPath: "<?php echo PJ_FRAMEWORK_LIBS_PATH; ?>pj/img/flags/",
					tooltip: "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sit amet faucibus enim."
				});
			});
		})(jQuery_1_8_2);
	</script>
	<?php
}
?>