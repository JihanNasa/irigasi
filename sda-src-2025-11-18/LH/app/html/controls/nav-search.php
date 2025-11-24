<div
	onkeypress="nsp.searchKeyPress(event, '<?= $this->cur_search?>', '<?=$this->url_query?>', '<?= $this->url_path ?>', <?= $this->jump_jsfuncname ?>)"
	onclick="nsp.searchClick(event, '<?= $this->cur_search?>', '<?=$this->url_query?>', '<?= $this->url_path ?>', <?= $this->jump_jsfuncname ?>)"
	>
	<div class="form-inline mr-auto my-2 my-md-0 mw-100 navbar-search">
		<div class="input-group">
			<input type="text" class="form-control bg-light border-0 small"
				placeholder="Search for..." aria-label="Search" id="ns#s"
				value="<?= htmlentities($this->cur_search) ?>">
			<div class="input-group-append">
				<button class="btn btn-secondary" type="button" id="ns#c">
					<i class="fas fa-backspace fa-sm"></i>
				</button>
				<button class="btn btn-primary" type="button" id="ns#f">
					<i class="fas fa-search fa-sm"></i>
				</button>
			</div>
		</div>
	</div>
</div>
