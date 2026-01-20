
<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package SKT Corp
 */
?>
	<div class="clear"></div>
</div>
<footer id="footer">
	<div class="container">
        <aside class="widget">
        	<?php dynamic_sidebar('footer-1'); ?>
        </aside>
        <aside class="widget">
        	<?php dynamic_sidebar('footer-2'); ?>
        </aside>
        <aside class="widget last">
        	<?php dynamic_sidebar('footer-3'); ?>
        </aside>
        <div class="clear"></div>
    </div>

</footer>
<div id="copyright">
	<div class="container">
    	<div class="left">
        	<?php if( of_get_option('footertext', true) == 1) { ?>
            	<?php _e('Go to Appearance >> Theme Options >> Restore Defaults','skt-corp'); ?>
            <?php } else { ?>
				<?php bloginfo('name'); ?> <?php esc_html_e('Theme By ','skt-corp');?> 
         		<a href="<?php echo esc_url('https://www.sktthemes.org/shop/skt_corp/');?>" target="_blank">
        			<?php esc_html_e('SKT Corp','skt-corp'); ?>
        		</a>
            <?php } ?>
        </div>
    	<div class="right">
        	<?php if( of_get_option('footerlinks', true) == 1) { ?>
            	<?php _e('Go to Appearance >> Theme Options >> Restore Defaults','skt-corp'); ?>
            <?php } else { ?>
				<?php echo of_get_option('footerlinks', true); ?>
            <?php } ?>
        </div>
        <div class="clear"></div>
    </div>
</div>

<?php wp_footer(); ?>

</body>
</html>