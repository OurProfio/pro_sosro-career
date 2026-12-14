<?php

it('renders the program page jumbotron and all 3 interactive program sections', function () {
    $response = $this->get(route('guest.program'));

    $response->assertOk()
        ->assertSee('Peluang Menanti, Mari Berkembang Bersama')
        ->assertSee('Ikuti kegiatan dan program kami di PT Sinar Sosro Gunung Slamat untuk berkembang, memperluas jaringan, dan meraih kesuksesan bersama.')
        ->assertSee('Management Trainee')
        ->assertSee('Guru Magang')
        ->assertSee('Pemagangan Sales')
        ->assertSee('Internship')
        ->assertSee('Apa Kata Management Trainee Kami?')
        ->assertSee('Apa Kata Guru Magang Kami?')
        ->assertSee('Apa Kata Pemagangan Sales Kami?')
        ->assertSee('Apa Kata Internship Kami?')
        ->assertSee('Hary Yantaro')
        ->assertSee('Bagas Dwi Putera')
        ->assertSee('Akbar Putra Andika')
        ->assertSee('Apta Bagas')
        ->assertSee('Risandy Arfisyaputra')
        ->assertSee('Moh. Arif Rahmatulloh')
        ->assertSee('Kusnadi, ST')
        ->assertSee('Aji Tresna')
        ->assertSee('Sales Motoris')
        ->assertDontSee('Sales Jakarta & Banten')
        ->assertSee('Lalu Rusli')
        ->assertSee('Sales Magang')
        ->assertSee('Rijal Azmi')
        ->assertSee('Aloysius Fernando')
        ->assertSee('Faruchrunisa Zahra')
        ->assertSee('Aulia Adam Firmansyah')
        ->assertSee('Alexandra Aldrich Prajitno')
        ->assertSee('Binus University - HC Wilayah Intern')
        ->assertDontSee('Bina Nusantara University')
        ->assertSee('Marcella Saputra')
        ->assertSee('const isTransparentNav = true', false)
        ->assertSee(route('guest.program'));
});
