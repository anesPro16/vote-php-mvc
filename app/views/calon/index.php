<div class="container mx-auto px-4 py-8">
  <h2 class="text-2xl font-bold mb-4 text-gray-800">List Calon</h2>
  <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 mb-2 rounded" onclick="openModalCalon('add')">
    Tambah Calon
  </button>

  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-200">
      <thead>
        <tr class="border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
          <th class="px-4 py-2">No.</th>
          <th class="px-4 py-2">Nama</th>
          <th class="px-4 py-2">Foto</th>
          <th class="px-4 py-2 text-right">Suara</th>
          <th class="px-4 py-2 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        <?php 
        $i = 1;
        foreach ($data['calon'] as $c): ?>
          <tr>
            <td class="px-4 py-2 text-gray-800"><?= $i++ ?></td>
            <td class="px-4 py-2 text-gray-800"><?= $c['nama'] ?></td>
            <td class="px-4 py-2 text-gray-800">
              <img src="<?= BASEURL . 'img/' . $c['foto'] ?>" alt="<?= $c['nama'] ?>" width="70">
            </td>
            <td class="px-4 py-2 text-gray-800 text-right"><?= $c['suara'] ?></td>
            <td class="px-4 py-2 text-gray-800 text-right">
              <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="openModalCalon('edit', '<?= $c['id'] ?>', '<?= $c['nama'] ?>', '<?= $c['foto'] ?>')">Ubah</button>
              <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="openModalDelete('<?= $c['id'] ?>')">Hapus</button>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Calon -->
<div id="modalCalon" class="fixed z-10 inset-0 overflow-y-auto hidden">
  <div class="flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
      <div id="modalCalonContent" class="mb-4">
        <h2 id="modalCalonTitle" class="text-xl font-bold"></h2>
      </div>
      <form id="modalCalonForm" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" id="calonId">
        <input type="hidden" name="foto_lama" id="fotoLama">
        <div class="mb-4">
          <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
          <input type="text" name="nama" id="calonNama" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
        </div>
        <div class="mb-4">
          <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>
          <input type="file" name="foto" id="calonFoto" class="mt-1 block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer focus:outline-none">
          <div id="oldFotoContainer" class="mt-2">
            <label class="block text-sm font-medium text-gray-700">Foto Lama</label>
            <img id="oldFoto" src="" alt="Foto Lama" class="mt-1 w-20">
          </div>
        </div>
        <div class="flex justify-end mt-4">
          <button type="button" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2" onclick="closeModalCalon('modalCalon')">Batal</button>
          <button id="modalCalonSubmit" type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Delete -->
<div id="modalDelete" class="fixed z-10 inset-0 overflow-y-auto hidden">
  <div class="flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
      <div id="modalDeleteContent" class="mb-4">
        <h2 id="modalDeleteTitle" class="text-xl font-bold">Konfirmasi Hapus</h2>
        <p>Apakah Anda yakin ingin menghapus data ini?</p>
      </div>
      <div class="flex justify-end mt-4">
        <button type="button" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2" onclick="closeModalCalon('modalDelete')">Batal</button>
        <button id="modalDeleteConfirm" type="button" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="">Hapus</button>
      </div>
    </div>
  </div>
</div>
