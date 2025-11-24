<?php


class api_refs_kecamatan extends CJsonCode{

	private $tb;

	function __construct() {
		parent::__construct();
		include_once app_data_file('kecamatan');
		$this->tb = new DKecamatan();
	}

	function data_to_send() {
	   return $this->tb->get_kecamatan_kota();
	}
}
