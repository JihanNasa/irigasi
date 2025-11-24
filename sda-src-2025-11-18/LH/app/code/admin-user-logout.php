<?php
class admin_user_logout extends CHtmlCode {

	function __construct() {
		parent::__construct('User Logout');
	}

	function pre_index() {
		$this->ses->clear_uid();
		$this->ses->exitMsg('/');
	}

}
