<?php


class api_refs_kabkota extends CJsonCode{

	private $tb;

	function __construct() {
		parent::__construct();
		include_once app_data_file('kabkota');
		$this->tb = new DKabKota();
	}

	function data_to_send() {
	   return $this->tb->get_kabkota();
	}
}
