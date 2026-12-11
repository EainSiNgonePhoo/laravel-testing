<x-layout>
    <div class="mx-auto max-w-[1500px] w-100">
        <form action="/ideas" class="" method="POST">
            @csrf
            <div class="mx-auto ">
                <label for="description"> Create New Idea</label>
                <div>
                    <textarea name="description" id="description" cols="30" rows="10"
                        class="textarea w-full @error('description') textarea-error @enderror">
                </textarea>
                    <x-forms.error name="description" />



                </div>
                <p class="mt-3 text-sm text-amber-950">Have an idea you want to save for later?</p>
            </div>
            <div class="flex justify-end">
                <div class="mt-2 mx-3 flex items-center  gap-x-6">
                    <button type="reset"
                        class="rounded-md px-3 py-2 text-sm font-semibold text-white bg-gray-200">cancle</button>
                </div>
                <div class="mt-2 flex items-center  gap-x-6">
                    <button type="submit"
                        class="rounded-md px-3 py-2 text-sm font-semibold text-white bg-blue-400">Save</button>
                </div>
            </div>
        </form>


    </div>


</x-layout>
