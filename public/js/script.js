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
    document.getElementById('modalForm').action = 'http://localhost/vote/public/AdminController/updateStatusVote';
    document.getElementById('userId').value = id;
    document.getElementById('status_vote').value = status_vote;
    document.getElementById('statusVoteField').classList.remove('hidden');
    document.getElementById('confirmText').classList.add('hidden');
    document.getElementById('modalSubmit').innerText = 'Simpan';
  } else if (type === 'reset') {
    document.getElementById('modalTitle').innerText = 'Konfirmasi Reset';
    document.getElementById('modalForm').action = 'http://localhost/vote/public/AdminController/resetStatusVote';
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
function openModalCalon(type, id = null, nama = '', foto = '') {
  const modalForm = document.getElementById('modalCalonForm');
  const modalTitle = document.getElementById('modalCalonTitle');
  const calonId = document.getElementById('calonId');
  const calonNama = document.getElementById('calonNama');
  const calonFoto = document.getElementById('calonFoto');
  const modalSubmit = document.getElementById('modalCalonSubmit');
  const oldFotoContainer = document.getElementById('oldFotoContainer');
  const oldFoto = document.getElementById('oldFoto');
  const fotoLama = document.getElementById('fotoLama');

  if (modalForm && modalTitle && calonId && calonNama && calonFoto && modalSubmit) {
    const BASEURL = 'http://localhost/vote/public/';
    modalForm.action = type === 'add' ? 'http://localhost/vote/public/AdminController/add' : 'http://localhost/vote/public/AdminController/update';
    modalTitle.innerText = type === 'add' ? 'Tambah Calon' : 'Ubah Calon';
    calonId.value = id || '';
    calonNama.value = nama || '';
    calonFoto.value = '';
    fotoLama.value = foto || '';

    modalSubmit.innerText = type === 'add' ? 'Tambah' : 'Ubah';

    if (type === 'edit' && foto) {
      oldFotoContainer.classList.remove('hidden');
      oldFoto.src = 'http://localhost/vote/public/img/' + foto;
    } else {
      oldFotoContainer.classList.add('hidden');
      oldFoto.src = '';
    }

    document.getElementById('modalCalon').classList.remove('hidden');
  } else {
    console.error('One or more elements are missing in the DOM.');
  }
}

function closeModalCalon(modalId) {
  document.getElementById(modalId).classList.add('hidden');
}

function openModalDelete(id) {
  const modalDeleteConfirm = document.getElementById('modalDeleteConfirm');
  modalDeleteConfirm.onclick = function() {
    window.location.href = 'http://localhost/vote/public/AdminController/delete/' + id;
  };
  document.getElementById('modalDelete').classList.remove('hidden');
}