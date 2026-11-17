<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Text;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $texts = Text::with('user')->latest()->get();
        $users = User::with('role')->get();
        $bookings = Booking::with(['user', 'table'])->latest()->get(); // Все брони

        return view('admin.index', compact('texts', 'users', 'bookings'));
    }

    public function deleteText($id)
    {
        Text::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Статья удалена');
    }

    public function changeRole(Request $request, $id)
    {
        User::findOrFail($id)->update(['role_id' => $request->role_id]);
        return redirect()->back()->with('success', 'Роль изменена');
    }

    public function cancelBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Бронь отменена администратором');
    }
}