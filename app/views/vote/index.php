<div class="container mx-auto px-4 py-0">
  <!-- <h2 class="text-2xl font-bold mb-4 text-gray-800">List Calon</h2> -->
  
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($data['calon'] as $c): ?>
      <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <img class="w-full h-auto object-cover" src="<?= BASEURL . 'img/' . $c['foto'] ?>" alt="<?= $c['nama'] ?>">
        <div class="p-4">
          <h3 class="capitalize text-xl font-semibold text-gray-800"><?= $c['nama'] ?></h3>
          <div class="mt-2 flex justify-end">
            <!-- <a href="">Vote</a> -->
            <form action="<?= BASEURL ?>VoteController/vote/<?= $c['id'] . '/' . $_SESSION['user_id'] ?>" method="post">
              <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" type="submit">Vote</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</div>
