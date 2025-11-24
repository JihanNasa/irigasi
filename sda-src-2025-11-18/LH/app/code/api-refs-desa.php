<?php


class api_refs_desa extends CJsonCode{

	private $tb;

	function __construct() {
		parent::__construct();
		include_once app_data_file('desa');
		$this->tb = new DDesa();
	}

	function data_to_send() {
	   return $this->tb->get_desa_kota();
	}
}
