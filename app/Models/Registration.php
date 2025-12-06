<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Validation;

use function PHPSTORM_META\map;

class Registration extends Model
{
    protected $table            = 'registrars';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['id', 'recruitment_id', 'name', 'nim', 'class', 'majors', 'gender', 'birthplace', 'birthday', 'address', 'phone', 'email', 'talent', 'reason', 'interested_department', 'photo', 'moriest', 'amt', 'lkm', 'status'];

    protected $useTimestamps    = true;
    protected $beforeInsert   = ['map'];
    protected $beforeUpdate   = [];
    protected $afterFind      = ['checkAvailability'];

    public function initialize()
    {
        $this->setValidationRules(Validation::$registrar);
        $this->setValidationMessages(Validation::$registrar_errors);
    }

    public function checkAvailability(array $data): array
    {
        if (!$data['data'] && $data['method'] != 'findAll') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $data;
    }

    public function updateValidationRules(string $id): void
    {
        $this->validationRules['nim'] = "required|numeric|exact_length[9]|is_unique[members.nim,id,$id]|is_registered[$id]";
        $this->validationRules['photo'] = 'max_size[photo,1024]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]';
        $this->validationRules['moriest'] = 'max_size[moriest,1024]|mime_in[moriest,image/jpg,image/jpeg,image/png,application/pdf]';
        $this->validationRules['amt'] = 'max_size[amt,1024]|mime_in[amt,image/jpg,image/jpeg,image/png,application/pdf]';
        $this->validationRules['lkm'] = 'max_size[lkm,1024]|mime_in[lkm,image/jpg,image/jpeg,image/png,application/pdf]';
    }

    public function getByRecruitmentId($id)
    {
        return $this
            ->select('registrars.id, registrars.name, registrars.class, departments.name AS interested_department, registrars.status')
            ->join('departments', 'departments.id = interested_department')
            ->where('registrars.recruitment_id', $id)
            ->findAll();
    }

    public function get($id)
    {
        return $this
            ->select('registrars.*, departments.id AS interested_department, departments.name AS department_name')
            ->join('departments', 'departments.id = interested_department')
            ->find($id);
    }

    public function map(array $data): array
    {
        helper('text');
        
        $data['data']['id'] = $data['id'] ?? random_string(len: 10) . uniqid('re');
        $data['data']['name'] = ucwords(strtolower($data['data']['name']));
        $data['data']['class'] = strtoupper($data['data']['class']);
        $data['data']['birthplace'] = ucwords(strtolower($data['data']['birthplace']));
        
        return $data;
    }

    public function getFile($request, $field = '')
    {
        return ($_FILES[$field]['error'] == 0) ? $request->getFile($field) : null;
    }

    public function selection($id, $status)
    {
        $this->set('status', $status)->where('id', $id)->update();
        $data = $this->find($id);
        $data['status'] = 'Tidak Aktif';

        return $data;
    }

    public function statistics($id)
    {
        $registrarGender = $this
            ->select('gender AS labels')
            ->selectCount('*', 'series')
            ->groupBy('gender')
            ->where('recruitment_id', $id)
            ->findAll();

        $registrarClass = $this
            ->select('class AS labels')
            ->selectCount('*', 'series')
            ->groupBy('class')
            ->where('recruitment_id', $id)
            ->findAll();

        $recruitmentHistory = $this
            ->select('YEAR(recruitments.open) AS categories')
            ->selectCount('*', 'series')
            ->join('recruitments', 'recruitment_id = recruitments.id')
            ->groupBy('registrars.recruitment_id')
            ->findAll();

        $gender = $this->mapStatistic($registrarGender);
        $class = $this->mapStatistic($registrarClass);
        $recruitments = $this->mapStatistic($recruitmentHistory);

        return [
            'registrars' => [
                'gender' => $gender,
                'class' => $class,
            ],
            'recruitments' => $recruitments,
        ];
    }

    public function mapStatistic($data)
    {
        $result = array_combine(array_keys($data[0]), array_map(null, ...array_values($data)));
        $result['series'] = array_map('intval', $result['series']);

        return $result;
    }
}
