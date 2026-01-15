<?php

namespace App\Models;

use App\Entities\MassageAppointments;
use CodeIgniter\Model;

class MassageAppointmentsModel extends Model
{
    protected $table            = 'massage_appointments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'name',
        'appointment_datetime',
        'description',
    ];

    protected $returnType = MassageAppointments::class;

    protected $validationRules = [
        'name' => 'required|max_length[255]',
        'appointment_datetime' => 'required|valid_date',
        'description' => 'required',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Name is required',
            'max_length' => 'Name is maximum 255 characters',
        ],
        'appointment_datetime' => [
            'required' => 'Appointment date & time is required',
            'valid_date' => 'Invalid date format',
        ],
        'description' => [
            'required' => 'Description is required',
        ],
    ];

    /**
     * Checks if a 1-hour appointment overlaps an existing one
     */
    public function hasOverlap(string $start, ?int $ignoreId = null): bool
    {
        $end = date('Y-m-d H:i:s', strtotime($start . ' +1 hour'));

        $builder = $this->builder();

        $builder
            ->where('appointment_datetime <', $end)
            ->where('DATE_ADD(appointment_datetime, INTERVAL 1 HOUR) >', $start);

        if ($ignoreId !== null) {
            $builder->where('id !=', $ignoreId);
        }

        return $builder->countAllResults() > 0;
    }
}
