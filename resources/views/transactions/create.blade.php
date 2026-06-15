@extends('layout')

@section('title', 'تسجيل حركة جديدة')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">تسجيل حركة جديدة</h2>
            <a href="{{ route('transactions.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                رجوع
            </a>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- المادة -->
                <div>
                    <label class="block text-gray-700 mb-2">المادة <span class="text-red-500">*</span></label>
                    <select name="ItemID" 
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                            required>
                        <option value="">اختر المادة</option>
                        @foreach($items as $item)
                            <option value="{{ $item->ItemID }}">
                                {{ $item->ItemName }} (الكمية المتوفرة: {{ $item->Quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- نوع الحركة -->
                <div>
                    <label class="block text-gray-700 mb-2">نوع الحركة <span class="text-red-500">*</span></label>
                    <select name="TransactionType" 
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                            required>
                        <option value="IN">دخول (إضافة للمخزن)</option>
                        <option value="OUT">خروج (سحب من المخزن)</option>
                    </select>
                </div>

                <!-- الكمية -->
                <div>
                    <label class="block text-gray-700 mb-2">الكمية <span class="text-red-500">*</span></label>
                    <input type="number" 
                           name="Quantity" 
                           min="1"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                           required>
                </div>

                <!-- المستخدم -->
                <div>
                    <label class="block text-gray-700 mb-2">المستخدم <span class="text-red-500">*</span></label>
                    <select name="UserID" 
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                            required>
                        <option value="">اختر المستخدم</option>
                        @foreach($users as $user)
                            <option value="{{ $user->UserID }}">{{ $user->UserName }} ({{ $user->Role }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                    تسجيل الحركة
                </button>
            </div>
        </form>
    </div>
</div>
@endsection