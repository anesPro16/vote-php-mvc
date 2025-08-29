<!-- Modal -->
<div id="logoutModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden justify-center items-center">
	<div class="flex items-center justify-center min-h-screen">
		<div class="bg-white rounded-lg p-8">
			<h2 class="text-xl font-bold mb-4">Confirm Logout</h2>
			<p class="mb-6">Are you sure you want to logout?</p>
			<div class="flex justify-center">
				<button onclick="toggleModal()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">Cancel</button>
				<a href="<?= BASEURL ?>AuthController/logout" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</a>
			</div>
		</div>
	</div>
</div>

</div>
</main>
</div>
<!-- <script src="</?= BASEURL ?>js/jquery-3.3.1.min.js"></script>
<script src="</?= BASEURL ?>js/popper.min.js"></script>
<script src="</?= BASEURL ?>js/alpine.min.js"></script>
<script src="</?= BASEURL ?>js/flowbite.min.js"></script> -->
<!-- <script src="</?= BASEURL ?>js/tailwind.js"></script> -->
<script src="<?= BASEURL ?>js/script.js"></script>
	
</body>
</html>