<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ContactController extends BaseController
{
    public function index()
    {
        $model = new ContactMessageModel();
        return view('admin/contact/index', [
            'title' => 'Pesan masuk',
            'staff' => true,
            'messages' => $model->orderBy('id', 'DESC')->paginate(15),
            'topics' => ContactMessageModel::TOPICS,
            'pager' => $model->pager,
        ]);
    }

    public function detail(int $id)
    {
        $message = (new ContactMessageModel())->find($id);
        if (!$message) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/contact/detail', [
            'title' => 'Detail pesan',
            'staff' => true,
            'message' => $message,
            'topic' => ContactMessageModel::TOPICS[$message['topic']],
        ]);
    }
}
