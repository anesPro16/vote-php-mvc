<?php 

class Flasher {
	public static function setFlash($pesan, $aksi, $tipe)
	{
		$_SESSION['flash'] = [
			'pesan' => $pesan,
			'aksi'  => $aksi,
			'tipe'  => $tipe
		];
	}

	public static function flash()
	{
		if (isset($_SESSION['flash'])) {
			$alertType = self::getAlertType($_SESSION['flash']['tipe']);
			echo '<div class="' . $alertType . ' px-4 py-3 shadow-md rounded relative mb-4" role="alert">
			<strong class="font-bold">' . $_SESSION['flash']['pesan'] . '</strong>
			<span class="block sm:inline">' . $_SESSION['flash']['aksi'] . '</span>
			<span class="absolute top-0 bottom-0 right-0 px-4 py-3">
			<svg class="fill-current h-6 w-6 text-gray-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display=\'none\';">
			<title>Close</title>
			<path d="M14.348 5.652a1 1 0 00-1.414 0L10 8.586 7.066 5.652a1 1 0 10-1.414 1.414L8.586 10l-2.934 2.934a1 1 0 101.414 1.414L10 11.414l2.934 2.934a1 1 0 001.414-1.414L11.414 10l2.934-2.934a1 1 0 000-1.414z"/>
			</svg>
			</span>
			</div>';
			unset($_SESSION['flash']);
		}
	}

	private static function getAlertType($type)
	{
		switch ($type) {
			case 'success':
			return 'text-green-700 bg-green-100 dark:bg-green-200 dark:text-green-800';
			case 'danger':
			return 'text-red-700 bg-red-100 dark:bg-red-200 dark:text-red-800';
			case 'warning':
			return 'text-yellow-700 bg-yellow-100 dark:bg-yellow-200 dark:text-yellow-800';
			case 'info':
			return 'text-blue-700 bg-blue-100 dark:bg-blue-200 dark:text-blue-800';
			default:
			return 'text-gray-700 bg-gray-100 dark:bg-gray-200 dark:text-gray-800';
		}
	}
}
