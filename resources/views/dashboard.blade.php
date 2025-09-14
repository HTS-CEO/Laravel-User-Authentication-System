@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Welcome back, {{ $user->name }}!</h1>
                        <p class="text-gray-600 mt-2">Here's what's happening with your account.</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full">
                    </div>
                </div>

                <!-- Account Status Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Email Verification Status -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @if($isEmailVerified)
                                    <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                                @else
                                    <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl"></i>
                                @endif
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Email Verification</h3>
                                <p class="text-sm text-gray-600">
                                    @if($isEmailVerified)
                                        Your email is verified
                                    @else
                                        Please verify your email
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Login Method -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @if($isSocialUser)
                                    <i class="fas fa-share-alt text-blue-500 text-2xl"></i>
                                @else
                                    <i class="fas fa-envelope text-gray-500 text-2xl"></i>
                                @endif
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Login Method</h3>
                                <p class="text-sm text-gray-600">{{ $user->provider_name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Account Created -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-calendar text-purple-500 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Member Since</h3>
                                <p class="text-sm text-gray-600">{{ $user->created_at->format('M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="{{ route('profile.show') }}" 
                           class="flex items-center p-4 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-md transition-all duration-200">
                            <i class="fas fa-user-edit text-blue-500 text-xl mr-3"></i>
                            <div>
                                <h3 class="font-medium text-gray-900">Edit Profile</h3>
                                <p class="text-sm text-gray-600">Update your information</p>
                            </div>
                        </a>

                        @if(!$isSocialUser)
                        <a href="{{ route('profile.password.update') }}" 
                           class="flex items-center p-4 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-md transition-all duration-200">
                            <i class="fas fa-key text-green-500 text-xl mr-3"></i>
                            <div>
                                <h3 class="font-medium text-gray-900">Change Password</h3>
                                <p class="text-sm text-gray-600">Update your password</p>
                            </div>
                        </a>
                        @endif

                        @if(!$isEmailVerified)
                        <a href="{{ route('verification.send') }}" 
                           class="flex items-center p-4 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-md transition-all duration-200">
                            <i class="fas fa-envelope-open text-yellow-500 text-xl mr-3"></i>
                            <div>
                                <h3 class="font-medium text-gray-900">Verify Email</h3>
                                <p class="text-sm text-gray-600">Send verification email</p>
                            </div>
                        </a>
                        @endif

                        <button onclick="confirmDelete()" 
                                class="flex items-center p-4 bg-white rounded-lg border border-gray-200 hover:border-red-300 hover:shadow-md transition-all duration-200">
                            <i class="fas fa-trash text-red-500 text-xl mr-3"></i>
                            <div>
                                <h3 class="font-medium text-gray-900">Delete Account</h3>
                                <p class="text-sm text-gray-600">Permanently delete account</p>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="mt-8 bg-white border border-gray-200 rounded-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Account Information</h2>
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Account Type</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->provider_name }} Account</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('M d, Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4">Delete Account</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">
                    Are you sure you want to delete your account? This action cannot be undone.
                </p>
            </div>
            <div class="flex justify-center space-x-4 mt-4">
                <button onclick="closeDeleteModal()" 
                        class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Cancel
                </button>
                <form method="POST" action="{{ route('profile.destroy') }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <input type="password" name="password" placeholder="Enter password" required
                           class="px-3 py-2 border border-gray-300 rounded-md mr-2">
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete() {
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>
@endsection
