<div class="container mx-auto px-4 py-1">
  <h2 class="text-2xl font-bold mb-4 text-gray-800">List Calon</h2>
  <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 mb-2 rounded" onclick="openModal('reset')">
    Reset
  </button>

  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-200">
      <thead>
        <tr class="border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
          <th class="px-4 py-2">No.</th>
          <th class="px-4 py-2">email</th>
          <th class="px-4 py-2">Nama</th>
          <th class="px-4 py-2">Status Vote</th>
          <th class="px-4 py-2 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        <?php 
        $i=1;
        foreach ($data['users'] as $user): ?>
          <tr>
            <td class="px-4 py-2 text-gray-800"><?= $i++ ?></td>
            <td class="px-4 py-2 text-gray-800"><?= $user['email'] ?></td>
            <td class="px-4 py-2 text-gray-800"><?= $user['name'] ?></td>
            <td class="px-4 py-2 text-gray-800"><?= $user['status_vote'] ?></td>
            <td class="px-4 py-2 text-gray-800 text-right">
              <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="openModal('edit', <?= $user['user_id'] ?>, '<?= $user['status_vote'] ?>')">Ubah</button>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="modal" class="fixed z-10 inset-0 overflow-y-auto hidden">
  <div class="flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded-lg shadow-lg">
      <div id="modalContent" class="mb-4">
        <h2 id="modalTitle" class="text-xl font-bold"></h2>
      </div>
      <form id="modalForm" action="" method="post">
        <input type="hidden" name="id" id="userId" value="">
        <div id="statusVoteField" class="mb-4 hidden">
          <label for="status_vote" class="block text-sm font-medium text-gray-700">Status Vote</label>
          <select name="status_vote" id="status_vote" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            <option value="belum vote">Belum Vote</option>
            <option value="sudah vote">Sudah Vote</option>
            <option value="dilarang">Dilarang Vote</option>
          </select>
        </div>
        <div id="confirmText" class="hidden">
          <p>Apakah Anda yakin ingin mereset status vote semua pengguna?</p>
        </div>
        <div class="flex justify-end mt-4">
          <button type="button" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2" onclick="closeModal()">Batal</button>
          <button id="modalSubmit" type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
