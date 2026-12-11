<x-layout>
    <div class="mx-auto max-w-[1500px] w-100">
        <form action="/ideas/{{ $idea->id }}" class="" method="POST">
            @csrf
            @method('PATCH')
            <div class="mx-auto ">
                <label for="description"> Edit Your Id </label>
                <div>
                    <textarea name="description" 
                    id="description" cols="30" 
                    rows="10" class=" w-full required">
                        {{ $idea->description }}</textarea>
                        <x-forms.error name="description" />
                </div>
            </div>
            <div class="justify-end">

                <div class="mt-2 flex items-center  gap-x-6">
                    <button type="submit"
                        class="rounded-md px-3 py-2 text-sm font-semibold text-white bg-blue-400">Update
                    </button>
                    <button type="submit"
                    form="delete-idea-form"
                        class="rounded-md px-3 py-2 text-sm font-semibold bg-red-800 text-white ">Delete
                    </button>
                </div>
            </div>
        </form>
        <form id="delete-idea-form" action="/ideas/{{ $idea->id }}" method="POST">
            @csrf
            @method('DELETE')
        </form>
    </div>
</x-layout>
