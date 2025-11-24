<?php


class api_refs_irigasi extends CJsonCode{

	private $tb;

	function __construct() {
		parent::__construct();
		include_once app_data_file('irigasi');
		$this->tb = new DIrigasi();
	}

	function data_to_send() {
	   return $this->tb->get_select_irigasi();
	}
}
