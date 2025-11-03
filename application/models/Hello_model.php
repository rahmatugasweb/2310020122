<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hello_model extends CI_Model 
{

	public function hello_nim()
	{
		return "Halo, perkenalkan nama saya Siti Rahmawati NIM 2310020122";
	}

    public function hello_mvc()
    {
       return "Ini menggunakan MVC BUATAN 2310020122"; 
    }

    public function kelas()
    {
        return "Kelas 5B SI";
    }
}
