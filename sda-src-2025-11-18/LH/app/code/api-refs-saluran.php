<?php


class api_refs_saluran extends CJsonCode{

	private $tb;

	function __construct() {
		parent::__construct();
		include_once app_data_file('saluran');
		$this->tb = new DSaluran();
	}

	function data_to_send() {
	    return $this->tb->get_select_saluran();
	}
}
