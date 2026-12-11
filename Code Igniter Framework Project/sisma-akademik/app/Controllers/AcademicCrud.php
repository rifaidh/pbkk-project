<?php

namespace App\Controllers;

use App\Libraries\AcademicPhoto;
use App\Models\AcademicModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

abstract class AcademicCrud extends BaseController
{
    /** @var class-string<AcademicModel> */
    protected string $modelClass;
    protected string $slug;
    protected string $title;
    protected string $description;
    protected string $identifier;
    protected array $fields;
    protected bool $hasPhoto = false;

    public function index(): string
    {
        $query = $this->request->getGet('q');
        $query = is_string($query) ? mb_substr(trim($query), 0, 100) : '';
        $model = $this->listQuery($this->model());
        $table = $model->tableName();
        $records = $model->search($query)->orderBy($table . '.nama', 'ASC')
            ->orderBy($table . '.id', 'ASC')->paginate(10);

        return view('academic/index', [
            ...$this->viewData(),
            'records' => $records,
            'query'   => $query,
            'pager'   => $model->pager,
        ]);
    }

    public function newRecord(): string
    {
        return $this->form();
    }

    public function edit(int $id): string
    {
        return $this->form($this->record($this->model(), $id));
    }

    public function create(): RedirectResponse
    {
        return $this->saveRecord();
    }

    public function update(int $id): RedirectResponse
    {
        return $this->saveRecord($id);
    }

    public function delete(int $id): RedirectResponse
    {
        $model = $this->model();
        $record = $this->record($model, $id);
        $url = site_url($this->slug);
        $failure = $this->deleteRestriction($id);
        if ($failure !== null) {
            return redirect()->to($url)->with('error', $failure);
        }

        try {
            if ($this->hasPhoto) {
                $model->where('foto', $record['foto']);
            }

            if (! $model->delete($id) || db_connect()->affectedRows() !== 1) {
                return redirect()->to($url)->with('error', 'Data telah berubah. Muat ulang halaman dan coba lagi.');
            }
        } catch (DatabaseException $exception) {
            log_message('error', 'Gagal menghapus data akademik. Kode database {code}.', ['code' => $exception->getCode()]);

            return redirect()->to($url)->with('error', $this->deleteRestriction($id) ?? 'Data gagal dihapus. Coba lagi.');
        }

        (new AcademicPhoto())->remove($record['foto'] ?? null);

        return redirect()->to($url)->with('success', 'Data berhasil dihapus.');
    }

    public function photo(int $id): ResponseInterface
    {
        if (! $this->hasPhoto) {
            throw PageNotFoundException::forPageNotFound();
        }

        $record = $this->record($this->model(), $id);
        $path = (new AcademicPhoto())->path($record['foto']);
        $contents = $path === null ? false : @file_get_contents($path);
        if ($contents === false) {
            throw PageNotFoundException::forPageNotFound();
        }

        $mime = match (pathinfo($path, PATHINFO_EXTENSION)) {
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        };

        return $this->response
            ->setContentType($mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody($contents);
    }

    protected function listQuery(AcademicModel $model): AcademicModel
    {
        return $model;
    }

    protected function formOptions(): array
    {
        return [];
    }

    protected function deleteRestriction(int $id): ?string
    {
        return null;
    }

    private function model(): AcademicModel
    {
        return new $this->modelClass();
    }

    private function record(AcademicModel $model, int $id): array
    {
        return $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function viewData(): array
    {
        return [
            'title'       => $this->title,
            'description' => $this->description,
            'active'      => $this->slug,
            'identifier'  => $this->identifier,
            'fields'      => $this->fields,
            'hasPhoto'    => $this->hasPhoto,
            'isAdmin'     => session()->get('user')['role'] === 'admin',
        ];
    }

    private function form(?array $record = null): string
    {
        return view('academic/form', [
            ...$this->viewData(),
            'record' => $record,
            'options' => $this->formOptions(),
        ]);
    }

    private function saveRecord(?int $id = null): RedirectResponse
    {
        $model = $this->model();
        $record = $id === null ? null : $this->record($model, $id);
        $formUrl = site_url($this->slug . ($id === null ? '/tambah' : '/' . $id . '/edit'));
        $data = [];
        $rules = [];

        foreach ($this->fields as $name => $field) {
            $input = $this->request->getPost($name);
            $data[$name] = is_string($input) ? trim($input) : '';
            $rules[$name] = ['label' => $field['label'], 'rules' => $field['rules']];
        }

        if ($this->identifier === 'kode') {
            $data['kode'] = strtoupper($data['kode']);
        }

        $unique = $model->tableName() . '.' . $this->identifier;
        $rules[$this->identifier]['rules'] .= '|is_unique[' . $unique . ($id === null ? '' : ',id,' . $id) . ']';
        $upload = $this->hasPhoto ? $this->request->getFile('foto') : null;
        $hasUpload = $upload !== null && $upload->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasUpload) {
            $rules['foto'] = [
                'label' => 'Foto',
                'rules' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]'
                    . '|mime_in[foto,image/jpeg,image/png,image/webp]|max_dims[foto,4000,4000]',
            ];
        }

        if (! $this->validateData($data, $rules)) {
            return redirect()->to($formUrl)->withInput()->with('errors', $this->validator->getErrors());
        }

        if (array_key_exists('dosen_id', $data) && $data['dosen_id'] === '') {
            $data['dosen_id'] = null;
        }

        $photos = new AcademicPhoto();
        if ($hasUpload) {
            try {
                $data['foto'] = $photos->store($upload);
            } catch (HTTPException $exception) {
                log_message('error', 'Gagal menyimpan foto akademik. Kode {code}.', ['code' => $exception->getCode()]);

                return redirect()->to($formUrl)->withInput()->with('error', 'Foto gagal disimpan. Pilih kembali foto dan coba lagi.');
            }
        }

        try {
            if ($id === null) {
                $saved = $model->insert($data) !== false;
            } else {
                if ($hasUpload) {
                    // A concurrent photo replacement must not leave an unreferenced file.
                    $model->where('foto', $record['foto']);
                }

                $saved = $model->update($id, $data) && db_connect()->affectedRows() === 1;
            }
        } catch (DatabaseException $exception) {
            log_message('error', 'Gagal menyimpan data akademik. Kode database {code}.', ['code' => $exception->getCode()]);
            $saved = false;
        }

        if (! $saved) {
            $photos->remove($data['foto'] ?? null);

            return redirect()->to($formUrl)->withInput()->with('error', 'Data gagal disimpan. Periksa isian atau muat ulang halaman dan coba lagi.');
        }

        if ($hasUpload) {
            $photos->remove($record['foto'] ?? null);
        }

        return redirect()->to(site_url($this->slug))->with('success', 'Data berhasil disimpan.');
    }
}
