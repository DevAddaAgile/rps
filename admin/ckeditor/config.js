/**
 * @license Copyright (c) 2003-2016, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see LICENSE.md or http://ckeditor.com/license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
	config.coreStyles_italic = { element : 'em', overrides : 'i' };
	//CKEDITOR.config.extraPlugins = 'uploadimage';
  config.allowedContent = true;
  //config.extraPlugins = 'uploadimage';
//config.imageUploadUrl = '/uploader/upload.php?type=Images';
    config.extraAllowedContent = 'section(*)[*]{*};i(*)[*]{*};center(*)[*]{*};div(*)';
    CKEDITOR.dtd.$removeEmpty.i = 0;

};
