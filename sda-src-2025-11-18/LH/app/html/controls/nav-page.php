<div
	onkeypress="
		nsp.pageKeyPress(event,
		<?=$this->cur_page?>,
		<?=$this->num_pages?>,
		'<?=$this->url_query?>',
		'<?=$this->url_path?>',
		<?=$this->jump_jsfuncname?>)"
	onclick="
		nsp.pageClick(event,
		<?=$this->cur_page?>,
		<?=$this->num_pages?>,
		'<?=$this->url_query?>',
		'<?=$this->url_path?>',
		<?=$this->jump_jsfuncname?>)"
	>
	<div class="btn-group">
		<button class="btn btn-info" id="nt#f">
			<i class="fas fa-sm fa-angle-double-left"></i>
		</button>
		<button class="btn btn-secondary" id="nt#l">
			<i class="fas fa-sm fa-angle-double-right"></i>
		</button>
	</div>
	<div class="btn-group">
		<button class="btn btn-info" id="nt#p">
			<i class="fas fa-sm fa-angle-left"></i>
		</button>
		<button class="btn btn-secondary" id="nt#n">
			<i class="fas fa-sm fa-angle-right"></i>
		</button>
	</div>
	<div class='btn-group'>
		<input type='text' name="p" class="btn btn-info" id="nt#h" min="1"
			max="99" size="2" maxlength="2" value='<?=$this->cur_page?>' />
		<button class="btn btn-secondary" id="nt#g">
			<i class="fas fa-sm fa-crosshairs"></i>
		</button>
	</div>
</div>
