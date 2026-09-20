<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Search & Filter Parameters
        |--------------------------------------------------------------------------
        */

        $search = $request->input('search');
        $status = $request->input('status');
        $customerType = $request->input('customer_type');


        /*
        |--------------------------------------------------------------------------
        | Customer Statistics
        |--------------------------------------------------------------------------
        */

        $totalCustomers = Customer::count();

        $corporateCount = Customer::where(
            'customer_type',
            'corporate'
        )->count();

        $smeCount = Customer::where(
            'customer_type',
            'sme'
        )->count();

        $retailCount = Customer::where(
            'customer_type',
            'retail'
        )->count();

        $governmentCount = Customer::where(
            'customer_type',
            'government'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Customer Query
        |--------------------------------------------------------------------------
        */

        $query = Customer::query();


        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($search) {

            $query->where(function ($q) use ($search) {

                $q->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                )
                    ->orWhere(
                        'customer_code',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'email',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'phone',
                        'like',
                        '%' . $search . '%'
                    );

            });

        }


        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($status && $status !== 'all') {

            $query->where(
                'status',
                $status
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Customer Type Filter
        |--------------------------------------------------------------------------
        */

        if ($customerType && $customerType !== 'all') {

            $query->where(
                'customer_type',
                $customerType
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Get Customers
        |--------------------------------------------------------------------------
        */

        $customers = $query
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view(
            'customers.index',
            compact(
                'customers',
                'search',
                'status',
                'customerType',
                'totalCustomers',
                'corporateCount',
                'smeCount',
                'retailCount',
                'governmentCount'
            )
        );
    }


    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        return view('customers.create');
    }


    /**
     * Store a newly created customer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'customer_code' => [
                'required',
                'string',
                'max:255',
                'unique:customers,customer_code',
            ],

            'customer_type' => 'nullable|string|max:255',

            'contact' => 'nullable|string|max:255',

            'email' => 'nullable|email|max:255',

            'phone' => 'nullable|string|max:255',

            'address' => 'nullable|string',

            'status' => 'required|string|in:active,inactive',

            'notes' => 'nullable|string',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CREATE CUSTOMER
        |--------------------------------------------------------------------------
        */

        $customer = Customer::create($validated);


        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'Customer',
            'title' => 'Customer created',
            'description' => "Customer {$customer->name} was created.",
            'type' => 'success',
        ]);


        return redirect()
            ->route('customers.index')
            ->with(
                'success',
                'Customer berhasil ditambahkan.'
            );
    }


    /**
     * Display the specified customer.
     */
    public function show(Customer $customer)
    {
        return view(
            'customers.show',
            compact('customer')
        );
    }


    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer)
    {
        return view(
            'customers.edit',
            compact('customer')
        );
    }


    /**
     * Update the specified customer.
     */
    public function update(
        Request $request,
        Customer $customer
    ) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'customer_code' => [
                'required',
                'string',
                'max:255',
                'unique:customers,customer_code,' . $customer->id,
            ],

            'customer_type' => 'nullable|string|max:255',

            'contact' => 'nullable|string|max:255',

            'email' => 'nullable|email|max:255',

            'phone' => 'nullable|string|max:255',

            'address' => 'nullable|string',

            'status' => 'required|string|in:active,inactive',

            'notes' => 'nullable|string',
        ]);


        /*
        |--------------------------------------------------------------------------
        | UPDATE CUSTOMER
        |--------------------------------------------------------------------------
        */

        $customer->update($validated);


        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'Customer',
            'title' => 'Customer updated',
            'description' => "Customer {$customer->name} was updated.",
            'type' => 'success',
        ]);


        return redirect()
            ->route('customers.index')
            ->with(
                'success',
                'Customer berhasil diperbarui.'
            );
    }


    /**
     * Remove the specified customer.
     */
    public function destroy(Customer $customer)
    {
        /*
        |--------------------------------------------------------------------------
        | STORE NAME BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $customerName = $customer->name;


        /*
        |--------------------------------------------------------------------------
        | DELETE CUSTOMER
        |--------------------------------------------------------------------------
        */

        $customer->delete();


        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'Customer',
            'title' => 'Customer deleted',
            'description' => "Customer {$customerName} was deleted.",
            'type' => 'success',
        ]);


        return redirect()
            ->route('customers.index')
            ->with(
                'success',
                'Customer berhasil dihapus.'
            );
    }
}
