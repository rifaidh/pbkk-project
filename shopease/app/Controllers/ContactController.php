<?php

namespace App\Controllers;

use App\Models\ContactMessageModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class ContactController extends BaseController
{
    public function index()
    {
        return view('frontend/contact', [
            'title' => 'Kontak',
            'topics' => ContactMessageModel::TOPICS,
        ]);
    }

    public function send()
    {
        $fields = ['name', 'email', 'topic', 'order_number', 'message'];
        $input = $this->request->getPost($fields);
        $data = [];
        foreach ($fields as $field) {
            $value = $input[$field] ?? null;
            $data[$field] = is_string($value) ? trim($value) : '';
        }

        $contact = site_url('contact') . '#contact-form';
        $topics = implode(',', array_keys(ContactMessageModel::TOPICS));
        if (!$this->validateData($data, [
            'name' => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email' => ['label' => 'Email', 'rules' => 'required|max_length[254]|valid_email'],
            'topic' => ['label' => 'Topik', 'rules' => "required|in_list[$topics]"],
            'order_number' => ['label' => 'Nomor pesanan', 'rules' => 'permit_empty|max_length[50]|alpha_dash'],
            'message' => ['label' => 'Pesan', 'rules' => 'required|min_length[10]|max_length[2000]'],
        ], [
            'name' => ['required' => 'Isi namamu.'],
            'email' => ['required' => 'Isi alamat emailmu.', 'valid_email' => 'Masukkan alamat email yang valid.'],
            'topic' => ['required' => 'Pilih topik pesan.', 'in_list' => 'Pilih salah satu topik yang tersedia.'],
            'order_number' => ['alpha_dash' => 'Nomor pesanan hanya boleh berisi huruf, angka, tanda hubung, atau garis bawah.'],
            'message' => ['required' => 'Isi pesanmu.', 'min_length' => 'Pesan harus berisi minimal 10 karakter.'],
        ])) {
            return redirect()->to($contact)->with('contact_input', $data)
                ->with('contact_errors', $this->validator->getErrors());
        }

        $key = 'contact-' . hash('sha256', $this->request->getIPAddress());
        if (!service('throttler')->check($key, 5, 600)) {
            return redirect()->to($contact)->with('contact_input', $data)
                ->with('error', 'Terlalu banyak pesan dalam waktu singkat. Coba lagi beberapa menit lagi.');
        }

        if ($data['order_number'] === '') {
            $data['order_number'] = null;
        }
        try {
            $saved = (new ContactMessageModel())->insert($data);
        } catch (DatabaseException $error) {
            log_message('error', 'Gagal menyimpan pesan kontak. Kode database {code}.', ['code' => $error->getCode()]);
            $saved = false;
        }

        if (!$saved) {
            return redirect()->to($contact)->with('contact_input', $data)
                ->with('error', 'Pesan belum tersimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('contact'))->with('success', 'Pesanmu sudah terkirim ke kotak masuk ShopEase.');
    }
}
