<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Products Variants') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(session('error'))
                    <div class="mb-4 px-4 py-3 bg-red-100 text-red-700 rounded-lg text-sm">
                        {{ session('error') }}
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="mb-4 px-4 py-3 bg-red-100 text-red-700 rounded-lg text-sm">
                        <ul>
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gray-900 text-white text-sm font-medium no-underline hover:opacity-80 transition-all">Back to detail</a>
                    <form action="{{ route('variants.store') }}" method="post" enctype="multipart/form-data"
                        id="productsForm">
                        @csrf
                        <div class="p-1 rounded-xl">
                            <div class="mb-4">
                                <label for="product_id"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Product
                                    <span class="text-red-500">*</span></label>
                                <select id="product_id" name="product_id"
                                    class="w-full rounded-lg border-gray-400">
                                    <option value="">Pilih Product</option>
                                    @foreach($products ?? [] as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="color_name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Color Name<span class="text-red-500">*</span></label>
                                <input type="text" id="color_name" name="color_name"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="Masukan color name disini ..." />
                            </div>
                            <div class="mb-4">
                                <label for="color_code"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Color Code<span class="text-red-500">*</span></label>
                                <input type="text" id="color_code" name="color_code"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="Masukan color code disini ..." />
                            </div>
                            <button type="submit"
                                class="flex items-center gap-2 bg-sky-200 hover:bg-sky-500 text-sky-600 hover:text-white rounded-full pl-6 pr-2 py-2 text-xs font-medium transition-all duration-300">
                                <span>Simpan</span>
                                <div class="bg-sky-100 hover:bg-sky-400 text-sky-600 hover:text-white w-8 h-8 flex items-center justify-center rounded-full transition-all duration-300">
                                    <i class="fi fi-sr-disk text-sm mt-1"></i>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>