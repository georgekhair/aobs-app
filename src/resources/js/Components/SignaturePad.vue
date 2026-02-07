<!-- resources/js/Components/SignaturePad.vue -->
<template>
  <div class="space-y-2">
    <canvas
      ref="canvas"
      class="border rounded w-full h-48 bg-white"
    ></canvas>

    <div class="flex gap-2">
      <button @click="clear" class="bg-gray-300 px-3 py-1 rounded">🧹 مسح</button>
      <button @click="emitSave" class="bg-blue-500 text-white px-3 py-1 rounded">💾 حفظ التوقيع</button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import SignaturePad from 'signature_pad'

const emit = defineEmits(['saved'])
const canvas = ref(null)
let signaturePad

onMounted(() => {
  signaturePad = new SignaturePad(canvas.value)
})

const clear = () => {
  signaturePad.clear()
}

const emitSave = () => {
  if (!signaturePad.isEmpty()) {
    const dataUrl = signaturePad.toDataURL()
    emit('saved', dataUrl)
  } else {
    alert('الرجاء التوقيع أولاً')
  }
}
</script>