const mix = require('laravel-mix');

/* ADMIN THEME */
mix.styles([
	'public/templates/crm/default/css/ltr/bootstrap.css',
	'public/templates/crm/default/css/ltr/bootstrap-extended.css',
	'public/templates/crm/default/css/ltr/components.css',
	'public/templates/crm/default/css/ltr/vertical-menu-modern.css',
], 'public/templates/crm/default/css/ltr/admin-bootstrap.min.css');
mix.styles([
	'public/templates/crm/default/css/rtl/bootstrap.css',
	'public/templates/crm/default/css/rtl/bootstrap-extended.css',
	'public/templates/crm/default/css/rtl/components.css',
	'public/templates/crm/default/css/rtl/vertical-menu-modern.css',
], 'public/templates/crm/default/css/rtl/admin-bootstrap.min.css');

// common base and admin
mix.styles([
	'public/templates/crm/default/css/theme.css',
], 'public/templates/crm/default/css/theme.min.css');
mix.styles([
	'public/templates/crm/default/css/ltr/theme.css',
], 'public/templates/crm/default/css/ltr/theme.min.css');
mix.styles([
	'public/templates/crm/default/css/rtl/theme.css',
], 'public/templates/crm/default/css/rtl/theme.min.css');

/* CRM Plugins */
mix.styles([
	'public/templates/pub/css/line-awesome.css',
	'public/templates/pub/css/summernote.css',
	'public/templates/pub/css/bootstrap-select.css',
	'public/templates/pub/css/bootstrap-tagsinput.css',
	'public/templates/pub/css/bootstrap-datetimepicker.css',
	'public/templates/pub/css/daterangepicker.css',
	'public/templates/pub/css/bootstrap-datatable.css',
	'public/templates/pub/css/flags.css',
], 'public/templates/pub/css/crm-default-plugins.min.css');
mix.scripts([
	'public/templates/pub/js/popper.js',
	'public/templates/pub/js/moment.js',
	'public/templates/pub/js/bootstrap.js',
	'public/templates/crm/default/js/app-menu.js',
	'public/templates/pub/js/bootstrap-select.js',
	'public/templates/pub/js/bootstrap-ajax-select.js',
	'public/templates/pub/js/bootstrap-tagsinput.js',
	'public/templates/pub/js/bootstrap-datetimepicker.js',
	'public/templates/pub/js/daterangepicker.js',
	'public/templates/pub/js/jquery-block-ui.js',
	'public/templates/pub/js/perfect-scrollbar.js',
	'public/templates/pub/js/unison.js',
	'public/templates/pub/js/chart.js',
	'public/templates/pub/js/summernote.js',
	'public/templates/pub/js/summernote-image-attributes.js',
	'public/templates/pub/js/pace.js',
	'public/templates/pub/js/datatable.js',
	'public/templates/pub/js/alpine.js',
	'public/templates/pub/js/bootstrap-table.min.js',
	'public/templates/crm/partials/js/script.js'
], 'public/templates/crm/default/js/plugins.min.js');

/* Client Plugins */
mix.styles([
	'public/templates/pub/css/line-awesome.css',
	'public/templates/pub/css/summernote.css',
	'public/templates/pub/css/bootstrap-select.css',
	'public/templates/pub/css/bootstrap-datetimepicker.css',
	'public/templates/pub/css/daterangepicker.css',
	'public/templates/pub/css/bootstrap-datatable.css',
], 'public/templates/pub/css/client-default-plugins.min.css');
mix.scripts([
	'public/templates/pub/js/popper.js',
	'public/templates/pub/js/moment.js',
	'public/templates/pub/js/daterangepicker.js',
	'public/templates/pub/js/bootstrap.js',
	'public/templates/crm/default/js/app-menu.js',
	'public/templates/pub/js/bootstrap-select.js',
	'public/templates/pub/js/bootstrap-ajax-select.js',
	'public/templates/pub/js/bootstrap-datetimepicker.js',
	'public/templates/pub/js/jquery-block-ui.js',
	'public/templates/pub/js/perfect-scrollbar.js',
	'public/templates/pub/js/unison.js',
	'public/templates/pub/js/chart.js',
	'public/templates/pub/js/summernote.js',
	'public/templates/pub/js/pace.js',
	'public/templates/pub/js/datatable.js',
	'public/templates/pub/js/alpine.js',
	'public/templates/pub/js/bootstrap-table.min.js',
	'public/templates/crm/partials/js/script.js'
], 'public/templates/crm/default/js/client-plugins.min.js');

/* common auth and Client bootstrap components */
mix.styles([
	'public/templates/crm/default/css/ltr/bootstrap.css',
	'public/templates/crm/default/css/ltr/bootstrap-extended.css',
	'public/templates/crm/default/css/ltr/components.css',
], 'public/templates/crm/default/css/ltr/bootstrap.min.css');
mix.styles([
	'public/templates/crm/default/css/rtl/bootstrap.css',
	'public/templates/crm/default/css/rtl/bootstrap-extended.css',
	'public/templates/crm/default/css/rtl/components.css',
], 'public/templates/crm/default/css/rtl/bootstrap.min.css');

/* SITE TEMPLATE */
mix.styles([
	'public/templates/pub/css/line-awesome.css',
], 'public/templates/pub/css/default-plugins.min.css');
mix.styles([
	'public/templates/site/default/css/app.css'
], 'public/templates/site/default/css/app.min.css');
mix.scripts([
	'public/templates/pub/js/popper.js',
	'public/templates/pub/js/moment.js',
	'public/templates/pub/js/bootstrap.js',
	'public/templates/pub/js/human-input-guard.js',
],  'public/templates/site/default/js/auth-script.min.js');

/* EXTERNAL LAYOUT   */
mix.scripts([
    'public/templates/pub/js/bootstrap.js',
    'public/templates/pub/js/bootstrap-table.min.js',
    'public/templates/pub/js/chart.js',
    'public/templates/site/partials/js/script.js',
], 'public/templates/site/default/js/external-script.min.js');

/* CLIENT TEMPLATE */
mix.styles([
	'public/templates/crm/client/css/ltr/theme.css'
], 'public/templates/crm/client/css/ltr/theme.min.css');
mix.styles([
	'public/templates/crm/client/css/rtl/theme.css'
], 'public/templates/crm/client/css/rtl/theme.min.css');
mix.styles([
	'public/templates/crm/client/css/theme.css',
], 'public/templates/crm/client/css/theme.min.css');
mix.styles([
	'public/templates/crm/client/css/mobile.css',
], 'public/templates/crm/client/css/mobile.min.css');
/* END CLIENT TEMPLATE */

mix.js('resources/js/app.js', 'public/js')
	.vue()
	.sass('resources/sass/app.scss', 'public/css');

mix.options({
	autoprefixer: {
		remove: false
	}
});

mix.version();
