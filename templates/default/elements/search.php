<div class="pjJlForm pjJlFormSearch pjJlFormSearchShort">
	<div class="row">
		<div class="col-lg-5 col-md-5 col-sm-4 col-xs-12">
			<div class="form-group">
				<label for=""><?php _pj__('front_i_am_looking_for');?></label>
				<input type="text" name="keyword" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars(stripslashes($_GET['keyword'])) : NULL; ?>" class="form-control" placeholder="<?php _pj__('front_keyword_placeholder');?>" />
			</div><!-- /.form-group -->
		</div><!-- /.col-lg-5 col-md-5 col-sm-4 col-xs-12 -->
		
		<div class="col-lg-5 col-md-5 col-sm-4 col-xs-12" style="z-index: 9;">
			<div class="form-group">
			    <label for="">Date range</label>
				<?php include ("templates/default/elements/datepicker.php");?>
			</div><!-- /.form-group -->
		</div><!-- /.col-lg-5 col-md-5 col-sm-4 col-xs-12 -->
		
		<input type="hidden" name="start_date" id="start_date_field" value="<?php echo isset($_GET['start_date']) ? htmlspecialchars(stripslashes($_GET['start_date'])) : NULL; ?>" />
        <input type="hidden" name="end_date" id="end_date_field" value="<?php echo isset($_GET['end_date']) ? htmlspecialchars(stripslashes($_GET['end_date'])) : NULL; ?>" />

		<div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 pjJlFormActions">
			<button type="submit" class="btn btn-default pjJlBtn pjJlBtnPrimary"><?php _pj__('front_btn_find_jobs');?></button><!-- /.btn btn-default pjJlBtn pjJlBtnPrimary -->
			<?php
			if ($tpl['option_arr']['o_seo_url'] == 'No')
			{ 
				?>
				<a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjLoad&amp;action=pjActionSearch" class="btn btn-link pjJlBtn pjJlBtnLink">
					<?php _pj__('front_advanced_search');?>
					<span class="caret"></span>
				</a>
				<?php
			}else{
				$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
				$path = $path == '/' ? '' : $path;
				?>
				<a href="<?php echo $path; ?>/job-search.html" class="btn btn-link pjJlBtn pjJlBtnLink">
					<?php _pj__('front_advanced_search');?>
					<span class="caret"></span>
				</a>
				<?php
			} 
			?>
		</div><!-- /.col-lg-2 col-md-2 col-sm-4 col-xs-12 pjJlFormActions -->
	</div><!-- /.row -->
</div><!-- /.pjJlForm pjJlFormSearch pjJlFormSearchShort -->