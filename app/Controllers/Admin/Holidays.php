<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\HolidayModel;

class Holidays extends BaseController
{
    protected $holidayModel;

    public function __construct()
    {
        $this->holidayModel = new HolidayModel();
    }

    // Display all holidays
    public function index()
    {
        $holidays = $this->holidayModel->orderBy('holiday_date', 'ASC')->findAll();
        return view('admin/holidays', ['holidays' => $holidays]);
    }

    // Add a holiday
    public function add()
    {
        $data = [
            'holiday_date' => $this->request->getPost('holiday_date'),
            'holiday_name' => $this->request->getPost('holiday_name')
        ];

        $this->holidayModel->insert($data);
        return redirect()->to('/admin/holidays')->with('success', 'Holiday added successfully');
    }

    // Delete a holiday
    public function delete($id)
    {
        $this->holidayModel->delete($id);
        return redirect()->to('/admin/holidays')->with('success', 'Holiday removed successfully');
    }
}
