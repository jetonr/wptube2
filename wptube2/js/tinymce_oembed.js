(function() {
	tinymce.create('tinymce.plugins.WPT2oEmbed', {
		init : function(ed, url) {
			ed.addButton('wpt2oembed', {
				title : 'Embed a Video - oEmbed',
				image : url+'/../images/video_icon.png',
				onclick : function() {                    
                    var prompt_text = prompt("Link to Video (oEmbed - Supported Sites)", "");
					var caret = "caret_pos_holder";
					var insert = "[embed width='545']" + prompt_text + "[/embed]<span id="+caret+"></span>";
                    if (prompt_text != null && prompt_text != 'undefined')
					{
                       	ed.execCommand('mceInsertContent', false, insert);
						ed.selection.select(ed.dom.select('span#caret_pos_holder')[0]); //select the span
 						ed.dom.remove(ed.dom.select('span#caret_pos_holder')[0]); //remove the span
					}
                }
            });
        },
		createControl : function(n, cm) {
			return null;
		},
		getInfo : function() {
			return {
				longname : "oEmbed - Link",
				author : 'Jeton Ramadani',
				authorurl : 'http://jrwebstudio.com/',
				infourl : 'http://jrwebstudio.com/',
				version : "1.0"
			};
		}
	});
	tinymce.PluginManager.add('wpt2oembed', tinymce.plugins.WPT2oEmbed);
})();