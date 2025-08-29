// Utility function to toggle visibility
function toggleVisibility(elementId) {
  document.getElementById(elementId).classList.toggle('hidden');
}

// Toggle mobile menu and user menu
document.getElementById('mobile-menu-button').addEventListener('click', () => toggleVisibility('mobile-menu'));
document.getElementById('user-menu-button').addEventListener('click', () => toggleVisibility('user-menu'));

// Modal logout
function toggleModal(modalId) {
  toggleVisibility(modalId);
}

// Modal ubah status_vote dan konfirmasi reset
function openModal(type, id = null, status_vote = null) {
  const modal = document.getElementById('modal');
  const modalTitle = document.getElementById('modalTitle');
  const modalForm = document.getElementById('modalForm');
  const userId = document.getElementById('userId');
  const statusVoteField = document.getElementById('statusVoteField');
  const confirmText = document.getElementById('confirmText');
  const modalSubmit = document.getElementById('modalSubmit');
  
  if (type === 'edit') {
    modalTitle.innerText = 'Ubah Status Vote';
    modalForm.action = 'http://localhost/vote/public/AdminController/updateStatusVote';
    userId.value = id;
    document.getElementById('status_vote').value = status_vote;
    statusVoteField.classList.remove('hidden');
    confirmText.classList.add('hidden');
    modalSubmit.innerText = 'Simpan';
  } else if (type === 'reset') {
    modalTitle.innerText = 'Konfirmasi Reset';
    modalForm.action = 'http://localhost/vote/public/AdminController/resetStatusVote';
    statusVoteField.classList.add('hidden');
    confirmText.classList.remove('hidden');
    modalSubmit.innerText = 'Reset';
  }
  
  modal.classList.remove('hidden');
}

function closeModal() {
  toggleVisibility('modal');
}

// Modal add & edit calon
function openModalCalon(type, id = null, nama = '', foto = '') {
  const modal = document.getElementById('modalCalon');
  const modalTitle = document.getElementById('modalCalonTitle');
  const modalForm = document.getElementById('modalCalonForm');
  const calonId = document.getElementById('calonId');
  const calonNama = document.getElementById('calonNama');
  const calonFoto = document.getElementById('calonFoto');
  const modalSubmit = document.getElementById('modalCalonSubmit');
  const oldFotoContainer = document.getElementById('oldFotoContainer');
  const oldFoto = document.getElementById('oldFoto');
  const fotoLama = document.getElementById('fotoLama');
  
  const BASEURL = 'http://localhost/vote/public/';
  
  modalForm.action = type === 'add' ? `${BASEURL}AdminController/add` : `${BASEURL}AdminController/update`;
  modalTitle.innerText = type === 'add' ? 'Tambah Calon' : 'Ubah Calon';
  calonId.value = id || '';
  calonNama.value = nama || '';
  calonFoto.value = '';
  fotoLama.value = foto || '';
  modalSubmit.innerText = type === 'add' ? 'Tambah' : 'Ubah';
  
  if (type === 'edit' && foto) {
    oldFotoContainer.classList.remove('hidden');
    oldFoto.src = `${BASEURL}img/${foto}`;
  } else {
    oldFotoContainer.classList.add('hidden');
    oldFoto.src = '';
  }
  
  modal.classList.remove('hidden');
}

function closeModalCalon() {
  toggleVisibility('modalCalon');
}

function openModalDelete(id) {
  const modalDeleteConfirm = document.getElementById('modalDeleteConfirm');
  modalDeleteConfirm.onclick = () => {
    window.location.href = `http://localhost/vote/public/AdminController/delete/${id}`;
  };
  toggleVisibility('modalDelete');
}
