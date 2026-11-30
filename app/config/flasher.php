<?php

class Flasher {
    public static function set($pesan, $aksi = '', $tipe = 'success')
    {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'aksi'  => $aksi,
            'tipe'  => $tipe
        ];
    }

    public static function flash()
    {
        if( isset($_SESSION['flash']) ) {
            echo '<script>
                Swal.fire({
                    icon: "' . $_SESSION['flash']['tipe'] . '",
                    title: "' . $_SESSION['flash']['pesan'] . '",
                    showConfirmButton: false,
                    timer: 1500
                });
            </script>';
            unset($_SESSION['flash']);
        }
    }
}