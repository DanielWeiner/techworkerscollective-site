<?php
// This file is generated. Do not modify it manually.
return array(
	'logo-link' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'site/logo-link',
		'version' => '0.1.0',
		'title' => 'Logo Link',
		'category' => 'widgets',
		'icon' => '',
		'description' => 'A linkified version of the site logo SVG. Links to the site home page.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'site',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'attributes' => array(
			'size' => array(
				'type' => 'string',
				'default' => '1.5rem'
			)
		)
	),
	'member' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'site/member',
		'version' => '0.1.0',
		'title' => 'Member',
		'category' => 'theme',
		'icon' => 'id-alt',
		'description' => 'A member of the Collective',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'member',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
