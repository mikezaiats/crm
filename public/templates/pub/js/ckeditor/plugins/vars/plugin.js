var textOptions = []
var mail_key_id = $('#mail_key_id').val();
$.ajax({
	url: "/en/dynamic-email-contents/mail-key-tags/" + mail_key_id,
	success: function (data) {
		console.log("🚀 ~ data:", data)
		// create buttons as chips from data
		data.forEach(function (tag) {
			textOptions.push({ text: tag.title, value: `{ ${tag.tag} }` });
		});
	},
	error: function (error) { }
});



CKEDITOR.plugins.add('vars', {
	icons: 'vars',
	requires: 'placeholder',
	init: function (editor) {

		var pluginDirectory = this.path;
		const fullPath = pluginDirectory + 'styles/vars.css';

		editor.addContentsCss(fullPath);



		editor.ui.addRichCombo('vars', {
			label: 'Variables',
			title: 'Variables',
			command: 'vars',
			//  toolbar: 'insert',
			className: 'cke_vars',
			panel: {
				css: [CKEDITOR.skin.getPath('editor')].concat('styles/vars.css'),
				attributes: { role: 'listbox', 'aria-label': 'lang.panelTitle', className: 'cke_vars', class: 'cke_vars' }
			},
			init: function () {

				// Loop over each item in the textOptions array and add it as a choice in the dropdown.
				for (var i = 0; i < textOptions.length; i++) {
					var option = textOptions[i];
					// Add the option to the dropdown, setting its value and text.
					this.add(option.value, '<span class="cke_var">' + option.text + '</span>', option.text);
				}


			},
			onClick: function (value) {
				// Insert the text corresponding to the option chosen by the user.
				editor.insertText(value);

			}
		});
	}
});
