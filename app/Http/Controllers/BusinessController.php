<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\User;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Events\BusinessNameUpdated;
use Illuminate\Support\Facades\Auth;

class BusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $business = Business::where('user_id', Auth::id())->first();
        
        if ($business) {
            Log::info("Business data fetched successfully", ['business_id' => $business->business_id]);
            return response()->json($business);
        } else {
            Log::info("No business found for user", ['user_id' => Auth::id()]);
            return response()->json(['message' => 'No business found'], 404);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Business $Business)
    {
        return $Business->all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'business_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'business_Name' => 'required|string|max:255',
                'business_Email' => 'required|string|lowercase|email|max:255',
                'business_Province' => 'required|string|max:255',
                'business_City' => 'required|string|max:255',
                'business_Barangay' => 'required|string|max:255',
                'business_Address' => 'required|string|max:255',
                'business_Phone_Number' => 'required|string|max:255',
                'business_TIN'=> 'required|numeric',
                'business_Telephone_Number' => 'required|string|max:255',
                'business_Facebook' => 'nullable|string|max:255',
                'business_X' => 'nullable|string|max:255',
                'business_Instagram' => 'nullable|string|max:255',
                'business_Tiktok' => 'nullable|string|max:255'
            ]);

            Log::info("Request validation successfully.");
            
            $business_image = null; // Initialize the variable

            if ($request->hasFile('business_image')) {
                $image = $request->file('business_image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                
                // Store the image in the 'public/business_logos' directory
                $path = $image->storeAs('public/business_logos', $imageName);
                
                // Save only the filename for database storage
                $business_image = $imageName;
                
                Log::info("Image stored successfully", ['path' => $path, 'filename' => $business_image]);
            }

            // Ensure the user is of type 'owner' before creating the business     
            if ($request->user_id) {
                $user = User::find($request->user_id);
                Log::info("User id found");
                
                if ($user && $user->user_type == 'owner') {
                    $business = Business::create([
                        'business_image' => $business_image,  // Save the image filename here
                        'user_id' => $request->user_id,
                        'business_Name' => $request->business_Name,
                        'business_Email' => $request->business_Email,
                        'business_Province' => $request->business_Province,
                        'business_City' => $request->business_City,
                        'business_Barangay' => $request->business_Barangay,
                        'business_Address' => $request->business_Address,
                        'business_Phone_Number' => $request->business_Phone_Number,
                        'business_TIN'=> $request->business_TIN,
                        'business_Telephone_Number' => $request->business_Telephone_Number,
                        'business_Facebook' => $request->business_Facebook,
                        'business_X' => $request->business_X,
                        'business_Instagram' => $request->business_Instagram,
                        'business_Tiktok' => $request->business_Tiktok
                    ]);
                    
                    Log::info("Created record success");
                    return response()->json(['success' => true, 'business' => $business], 201);
                } else {
                    throw new \Exception('The selected user must be an owner.');
                }
            } else {
                throw new \Exception('User ID is required.');
            }
        } catch (Exception $e) {
            Log::error("Error creating business", ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'business_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'business_Name' => 'required|string|max:255',
                'business_Email' => 'required|string|lowercase|email|max:255',
                'business_Province' => 'required|string|max:255',
                'business_City' => 'required|string|max:255',
                'business_Barangay' => 'required|string|max:255',
                'business_Address' => 'required|string|max:255',
                'business_Phone_Number' => 'required|string|max:255',
                'business_Telephone_Number' => 'required|string|max:255',
                'business_Facebook' => 'nullable|string|max:255',
                'business_X' => 'nullable|string|max:255',
                'business_Instagram' => 'nullable|string|max:255',
                'business_Tiktok' => 'nullable|string|max:255'
            ]);
            
            $business = Business::findOrFail($id);
            $oldData = $business->toArray();
            $oldName = $business->business_Name;
            $oldImage = $business->business_image;
            
            $changes = [];
            $ignoreImageChange = false;

            if ($request->hasFile('business_image')) {
                $image = $request->file('business_image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();

                // Create archive directory if it doesn't exist
                if (!Storage::exists('public/business_logos/archive')) {
                    Storage::makeDirectory('public/business_logos/archive');
                }

                // Move the old image to the archive if it exists
                if ($oldImage && $oldImage !== 'default_logo.png' && $oldImage !== null) {
                    $oldImagePath = 'public/business_logos/' . $oldImage;
                    if (Storage::exists($oldImagePath)) {
                        Storage::move($oldImagePath, 'public/business_logos/archive/' . $oldImage);
                        Log::info("Old image archived", ['old_image' => $oldImage]);
                    }
                }

                // Store the new image using storeAs for consistent path handling
                $path = $image->storeAs('public/business_logos', $imageName);
                $business->business_image = $imageName;
                
                Log::info("New image stored", ['path' => $path, 'filename' => $imageName]);

                // Track the change only if the old image was not default or null
                if ($oldImage !== 'default_logo.png' && $oldImage !== null) {
                    $changes['business_image'] = ['old' => $oldImage, 'new' => $imageName];
                } else {
                    $ignoreImageChange = true;
                }
            }

            // Handle address changes
            $oldAddress = "{$oldData['business_Address']}, {$oldData['business_Barangay']}, {$oldData['business_City']}, {$oldData['business_Province']}";
            $newAddress = "{$request->input('business_Address')}, {$request->input('business_Barangay')}, {$request->input('business_City')}, {$request->input('business_Province')}";

            if ($oldAddress !== $newAddress) {
                $changes['business_Address'] = ['old' => $oldAddress, 'new' => $newAddress];
                $business->business_Address = $request->input('business_Address');
                $business->business_Barangay = $request->input('business_Barangay');
                $business->business_City = $request->input('business_City');
                $business->business_Province = $request->input('business_Province');
            }

            if ($oldName !== $request->input('business_Name')) {
                $changes['business_Name'] = ['old' => $oldName, 'new' => $request->input('business_Name')];
                $business->business_Name = $request->input('business_Name');
            }

            // Check other fields for changes
            $fieldsToCheck = [
                'business_Phone_Number', 'business_Telephone_Number', 'business_Email',
                'business_Facebook', 'business_X', 'business_Instagram', 'business_Tiktok',
            ];
            
            foreach ($fieldsToCheck as $field) {
                if ($oldData[$field] !== $request->input($field)) {
                    $changes[$field] = ['old' => $oldData[$field], 'new' => $request->input($field)];
                    $business->{$field} = $request->input($field);
                }
            }

            if (!empty($changes)) {
                Log::info('Event dispatching...', ['changes' => $changes]);
                event(new BusinessNameUpdated($business, $oldName, $business->business_Name, $changes, $oldImage, $ignoreImageChange));
            } else {
                Log::info('No changes detected, event not triggered');
            }

            $business->save();
            
            Log::info("Business updated successfully", ['business_id' => $business->business_id]);
            return response()->json(['success' => true, 'business' => $business]);
            
        } catch (Exception $e) {
            Log::error("Error updating business", ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        try {
            $business = Business::findOrFail($id);
            
            // Delete the business image if it exists
            if ($business->business_image && $business->business_image !== 'default_logo.png') {
                $imagePath = 'public/business_logos/' . $business->business_image;
                if (Storage::exists($imagePath)) {
                    Storage::delete($imagePath);
                    Log::info("Business image deleted", ['image' => $business->business_image]);
                }
            }
            
            $deleted = $business->delete();
            Log::info("Business deleted", ['business_id' => $id, 'success' => $deleted]);
            
            return response()->json(['success' => $deleted]);
        } catch (Exception $e) {
            Log::error("Error deleting business", ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function showBusiness(Request $request)
    {
        $user_id = $request->query('user_id');
        $business = Business::where('user_id', $user_id)->first();
        
        if (!$business) {
            return response()->json(['error' => 'Business record not found'], 404);
        }
        
        return response()->json($business);
    }
}