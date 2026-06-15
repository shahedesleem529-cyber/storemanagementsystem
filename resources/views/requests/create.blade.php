@extends('layout')

@section('title', 'طلب جديد')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">طلب مادة جديدة</h2>
            <a href="{{ route('requests.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                رجوع
            </a>
        </div>

        <form action="{{ route('requests.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- اسم القسم -->
                <div>
                    <label class="block text-gray-700 mb-2">اسم القسم <span class="text-red-500">*</span></label>
                    <input type="text" 
                           name="DepartmentName" 
                           value="{{ old('DepartmentName') }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                           required>
                </div>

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

                <!-- الكمية المطلوبة -->
                <div>
                    <label class="block text-gray-700 mb-2">الكمية المطلوبة <span class="text-red-500">*</span></label>
                    <input type="number" 
                           name="RequestedQuantity" 
                           min="1"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                           required>
                </div>

                <!-- المستخدم -->
                <div>
                    <label class="block text-gray-700 mb-2">مقدم الطلب <span class="text-red-500">*</span></label>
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
                    إرسال الطلب
                </button>
            </div>
        </form>
    </div>
</div>
@endsection