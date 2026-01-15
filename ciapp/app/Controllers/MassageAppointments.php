<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MassageAppointmentsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class MassageAppointments extends BaseController
{
    private MassageAppointmentsModel $massageAppointmentsModel;

    private $workingStartTime = '10:00';
    private $workingEndTime = '18:00';

    public function __construct()
    {
        $this->massageAppointmentsModel = new MassageAppointmentsModel();
    }

    public function index()
    {
        $massageAppointments = $this->massageAppointmentsModel
            ->orderBy('appointment_datetime', 'ASC')
            ->findAll();

        $occupiedByDate = [];

        foreach ($massageAppointments as $a) {
            $date = date('Y-m-d', strtotime($a->appointment_datetime));
            $hour = date('H:i', strtotime($a->appointment_datetime));
            $occupiedByDate[$date][] = $hour;
        }


        return view('MassageAppointments/index', ['massageAppointments' => $massageAppointments, 'workingStartTime' => $this->workingStartTime, 'workingEndTime' => $this->workingEndTime, 'occupiedByDate' => $occupiedByDate]);
    }

    public function create()
    {
        $date = $this->request->getPost('appointment_date');
        $time = $this->request->getPost('appointment_hour');

        $startDatetime = date('Y-m-d H:i:s', strtotime("$date $time"));

        if ($time < $this->workingStartTime || $time > $this->workingEndTime) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Appointments are allowed only between ' . $this->workingStartTime .
                    ' and ' . $this->workingEndTime . '.');
        }

        if ($this->massageAppointmentsModel->hasOverlap($startDatetime)) {
            return redirect()->back()
                ->with('errors', ['time' => 'This time slot is already booked'])
                ->withInput();
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'appointment_datetime' => $startDatetime,
            'description' => $this->request->getPost('description'),
        ];

        if (! $this->massageAppointmentsModel->insert($data)) {
            return redirect()->back()
                ->with('errors', $this->massageAppointmentsModel->errors())
                ->withInput();
        }

        return redirect()->to('massageAppointments')
            ->with('message', 'Massage Appointment successfully created');
    }


    public function update($id)
    {
        $massageAppointment = $this->getMassageAppointmentOr404($id);

        $date = $this->request->getPost('appointment_date');
        $time = $this->request->getPost('appointment_hour');

        $startDatetime = date('Y-m-d H:i:s', strtotime("$date $time"));

        $data = [
            'name' => $this->request->getPost('name'),
            'appointment_datetime' => $startDatetime,
            'description' => $this->request->getPost('description'),
        ];
        $massageAppointment->fill($data);

        if (!$massageAppointment->hasChanged()) {
            return redirect()->back()->with('message', 'Nothing to update');
        }

        if ($this->massageAppointmentsModel->hasOverlap($startDatetime, $id)) {
            return redirect()->back()
                ->with('errors', ['time' => 'This time slot is already booked'])
                ->withInput();
        }

        if ($time < $this->workingStartTime || $time > $this->workingEndTime) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Appointments are allowed only between ' . $this->workingStartTime .
                    ' and ' . $this->workingEndTime . '.');
        }

        if ($this->massageAppointmentsModel->save($massageAppointment)) {
            return redirect()->to('/massageAppointments')
                ->with('message', 'Massage appointment successfully updated');
        }

        return redirect()->back()
            ->with('errors', $this->massageAppointmentsModel->errors())
            ->withInput();
    }


    public function getMassageAppointmentOr404($id): \App\Entities\MassageAppointments
    {
        $massageAppointment = $this->massageAppointmentsModel->find($id);

        if($massageAppointment === null) {
            throw new PageNotFoundException("Massage appointment with id $id not found");
        }

        return $massageAppointment;
    }
}
