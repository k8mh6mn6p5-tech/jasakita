<?php

return [
    'required' => ':Attribute wajib diisi.', 'email' => 'Format email tidak valid.', 'unique' => ':Attribute sudah digunakan.',
    'digits_between' => 'Nomor HP harus terdiri dari :min–:max digit.', 'confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
    'current_password' => 'Kata sandi saat ini salah.', 'after' => 'Jadwal harus setelah waktu sekarang (WIB).',
    'date_format' => 'Format :attribute tidak valid.', 'integer' => ':Attribute harus bilangan bulat.', 'in' => 'Pilihan :attribute tidak valid.',
    'between' => ['numeric' => ':Attribute harus antara :min dan :max.'],
    'min' => ['string' => ':Attribute minimal :min karakter.', 'numeric' => ':Attribute minimal :min.', 'array' => 'Pilih setidaknya satu keahlian.'],
    'max' => ['string' => ':Attribute maksimal :max karakter.', 'numeric' => ':Attribute maksimal :max.', 'array' => 'Maksimal :max berkas.', 'file' => 'Ukuran berkas maksimal 2 MB.'],
    'image' => 'Gunakan gambar JPG atau PNG.', 'mimes' => 'Gunakan gambar JPG atau PNG.',
    'attributes' => ['name' => 'nama', 'role' => 'peran', 'phone' => 'nomor HP', 'password' => 'kata sandi', 'rating' => 'penilaian', 'comment' => 'komentar', 'skills' => 'keahlian', 'description' => 'deskripsi', 'reason' => 'alasan', 'moderation_note' => 'alasan moderasi', 'address' => 'alamat', 'estimated_rate' => 'tarif', 'scheduled_at' => 'jadwal', 'bio' => 'deskripsi jasa'],
];
