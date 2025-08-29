<div class="p-6" x-data="{
    quantity: 0,
    matunda: 15,
    error: '',
    modal: false,
    products: [
        { id: 1, name: 'Quickdrop Uniforms', price: 20000, image: '../public/images/fluits.png' },
        { id: 2, name: 'kofia', price: 10000, image: '../public/images/juice.jpeg' },
    ],
    selectedProduct: null,

    increment() {
        if(this.quantity < this.matunda){
            this.quantity++;
            this.error = '';
        }else{
            this.error = 'Out of Stock';
        }
    },

    decrement() {
        if(this.quantity > 0){
            this.quantity--;
            this.error = '';
        }else{
            this.error = 'Quantity cannot be less than 0';
        }
    },

    selectProduct(product) {
        this.selectedProduct = product;
        this.modal = true;
    },

}">
    <h1 class="text-2xl font-semibold">Quickdrop Uniforms </h1>

    <span>Selected Quantity: </span>
    <span x-text="quantity">0</span>


    <p x-text="error" class="text-red-500"></p>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <template x-for="product in products">
            <div @click="selectProduct(product)" class=" w-[300px] flex flex-col border rounded-lg">
                <img :src="product.image" class="w-full" alt="Quickdrop Uniforms">
                <p class="text-center mt-2" x-text="product.name"></p>
            </div>
        </template>
    </div>


    <div x-show="modal" x-transition class="fixed top-0 right-0 w-full h-full bg-black/50 flex justify-center items-center">
        <div @click="modal = false" class="absolute top-0 right-0 w-full h-full "></div>
        <div class="z-50 bg-white w-1/2 rounded-lg p-4">
            <div class="flex justify-end">
                <span @click="modal = false" class="cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </span>
            </div>
            <div @click="modal = true" class=" w-[300px] flex flex-col border rounded-lg">
                <img :src="selectedProduct.image" class="w-full" alt="Quickdrop Uniforms">
                <p class="text-center mt-2" x-text="selectedProduct.name"></p>
            </div>
        </div>
    </div>
</div>