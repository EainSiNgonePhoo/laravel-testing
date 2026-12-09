<x-layout>
    <div class="mx-auto max-w-[1500px] w-100">
        <form action="/ideas" class="" method="POST">
            @csrf
            <div class="mx-auto ">
                <label for="idea"> Edit Your Id </label>
                <div>
                    <textarea name="idea" id="idea" cols="30" rows="10" class="border w-full required">{{ $idea->description}}</textarea>
                </div>
               
            </div>
            <div class="justify-end">
              
                <div class="mt-2 flex items-center  gap-x-6">
                    <button type="submit"
                        class="rounded-md px-3 py-2 text-sm font-semibold text-white bg-blue-400">Update</button>
                </div>
            </div>
        </form>

        
    </div>


</x-layout>
