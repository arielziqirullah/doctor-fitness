<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $trainers = [
            [
                'name' => 'William',
                'certification' => 'Sertifikat Nasional',
                'price' => 'Rp. 300,000.00',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3'
            ],
            [
                'name' => 'Rio',
                'certification' => 'Bersertifikat',
                'price' => 'Rp. 300,000.00',
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3'
            ],
            [
                'name' => 'April',
                'certification' => 'Bersertifikat',
                'price' => 'Rp. 300,000.00',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-4.0.3'
            ],
            [
                'name' => 'Roni',
                'certification' => 'Bersertifikat',
                'price' => 'Rp. 300,000.00',
                'image' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?ixlib=rb-4.0.3'
            ]
        ];

        $benefits = [
            [
                'title' => 'Point 1',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
            ],
            [
                'title' => 'Point 2', 
                'description' => 'Curabitur blandit tempus porttitor. Integer posuere erat a ante.'
            ],
            [
                'title' => 'Point 3',
                'description' => 'Praesent commodo cursus magna, vel scelerisque nisl consectetur.'
            ],
            [
                'title' => 'Point 4',
                'description' => 'Aenean lacinia bibendum nulla sed consectetur.'
            ]
        ];

        return view('landing', compact('trainers', 'benefits'));
    }

    public function about()
    {
        return view('about');
    }

    public function packages()
    {
        return view('packages');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'terms' => 'required|accepted'
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'phone.required' => 'Nomor HP wajib diisi',
            'address.required' => 'Alamat wajib diisi',
            'terms.required' => 'Anda harus menyetujui syarat dan ketentuan'
        ]);

        // Here you can save to database
        // User::create($request->all());

        return redirect()->back()->with('success', 'Pendaftaran berhasil! Tim kami akan menghubungi Anda dalam 24 jam.');
    }
}