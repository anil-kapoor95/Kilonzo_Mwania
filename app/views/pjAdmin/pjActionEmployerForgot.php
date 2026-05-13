<div class="login-box">
	
	<h3><?php _pj__('adminForgot'); ?></h3>
	
	<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdmin&amp;action=pjActionEmployerForgot" method="post" id="frmForgotAdmin" class="form">
		<input type="hidden" name="forgot_employer" value="1" />
		<p>
			<label class="title"><?php _pj__('email'); ?>:</label>
			<span class="pj-form-field-custom pj-form-field-custom-before">
				<span class="pj-form-field-before"><abbr class="pj-form-field-icon-email"></abbr></span>
				<input type="text" name="forgot_email" id="forgot_email" class="pj-form-field required email w250" />
			</span>
		</p>
		<p>
			<label class="title">&nbsp;</label>
			<input type="submit" value="<?php _pj__('btnSend'); ?>" class="pj-button" />
			<a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdmin&amp;action=pjActionEmployerLogin" class="no-decor l10"><?php _pj__('lnkBack'); ?></a>
		</p>
		<?php
		if (isset($_GET['err']))
		{
			$titles = _pj__('error_titles', true);
			$bodies = _pj__('error_bodies', true);
			?>
			<em><label class="err"><?php echo @$titles[$_GET['err']]; ?><br><?php echo @$bodies[$_GET['err']]; ?></label></em>
			<?php
		}
		?>
	</form>
</div>