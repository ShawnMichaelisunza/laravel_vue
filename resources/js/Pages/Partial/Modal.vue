<template>
    <!-- Modal -->
    <dialog onclick="modal.close()" id="modal" class="p-6 bg-white rounded-lg shadow-lg w-[400px] ">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Modal Title</h2>
            <button onclick="modal.close()" class="text-gray-600 hover:text-gray-900 text-2xl">&times;</button>
        </div>
        <div>
            Lorem Ipsum is simply dummy text of the printing and typeset ever since the
            1500s, when an unknown printer took a galley of type and scrambled it to
            make a type specimen book. It has survived not only five centuries, but also
            the leap into electronic typesetting, remaining essentially unchanged. It
            was populari
        </div>

    </dialog>

</template>
