import { defineStore } from 'pinia'

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: JSON.parse(localStorage.getItem('cartItems')) || [],
  }),

  getters: {
    totalItems: (state) => state.items.reduce((total, item) => total + item.quantity, 0),
    totalPrice: (state) =>
      state.items.reduce((total, item) => total + item.price * item.quantity, 0),
  },

  actions: {
    addToCart(product) {
      const existingItem = this.items.find((item) => item.id === product.id)

      if (existingItem) {
        existingItem.quantity += 1
        this.saveCart()
        return
      }

      this.items.push({
        id: product.id,
        title: product.title,
        image: product.image,
        price: product.price,
        quantity: 1,
      })
      this.saveCart()
    
    },
    
    saveCart(){
      localStorage.setItem('cartItems',JSON.stringify(this.items))
    },
    removeFromCart(id) {
      this.items = this.items.filter((item) => item.id !== id)

      this.saveCart()
    },


    decreaseQuantity(id) {
      const item = this.items.find((cartItem) => cartItem.id === id)

      if (!item) return

      if (item.quantity === 1) {
        this.removeFromCart(id)
        return
      }

      item.quantity -= 1

      this.saveCart()
    },

    clearCart() {
      this.items = []

      this.saveCart() 
    },
  },
})

// Final result
// Add product
//      ↓
// cartStore.items
//      ↓
// saveCart()
//      ↓
// localStorage
//      ↓
// Refresh browser
//      ↓
// Load localStorage
//      ↓
// cartStore.items
//      ↓
// Product still there ✅