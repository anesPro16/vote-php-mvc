<script>
// Toggle mobile menu
document.getElementById('mobile-menu-button').addEventListener('click', function () {
	var mobileMenu = document.getElementById('mobile-menu');
	mobileMenu.classList.toggle('hidden');
});

	// Toggle user menu
	document.getElementById('user-menu-button').addEventListener('click', function () {
		var userMenu = document.getElementById('user-menu');
		userMenu.classList.toggle('hidden');
	});

	// modal logout
	function toggleModal() {
		const modal = document.getElementById('logoutModal');
		modal.classList.toggle('hidden');
	}

	// modal ubah status_vote dan konfir_reset
	function openModal(type, id = null, status_vote = null) {
		if (type === 'edit') {
			document.getElementById('modalTitle').innerText = 'Ubah Status Vote';
			document.getElementById('modalForm').action = '<?= BASEURL ?>AdminController/updateStatusVote';
			document.getElementById('userId').value = id;
			document.getElementById('status_vote').value = status_vote;
			document.getElementById('statusVoteField').classList.remove('hidden');
			document.getElementById('confirmText').classList.add('hidden');
			document.getElementById('modalSubmit').innerText = 'Simpan';
		} else if (type === 'reset') {
			document.getElementById('modalTitle').innerText = 'Konfirmasi Reset';
			document.getElementById('modalForm').action = '<?= BASEURL ?>AdminController/resetStatusVote';
			document.getElementById('statusVoteField').classList.add('hidden');
			document.getElementById('confirmText').classList.remove('hidden');
			document.getElementById('modalSubmit').innerText = 'Reset';
		}
		document.getElementById('modal').classList.remove('hidden');
	}

	function closeModal() {
		document.getElementById('modal').classList.add('hidden');
	}

	// modal add & edit calon
</script>