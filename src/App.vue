<template>
  <div>
    <h2>Image Upload & Display</h2>

    <!-- Upload Form -->
    <input type="file" @change="onFileChange">
    <button @click="uploadImage">Upload</button>

    <!-- Display Images -->
    <div v-for="img in images" :key="img.id" class="slot">
      <p>Image {{ img.id }}</p>
      <img :src="img.url" width="200" />
       <div>
            <button @click="deleteImage(img.id)">Delete</button>
          </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      selectedFile: null,
      images: []
    }
  },
  methods: {
    onFileChange(e) {
      this.selectedFile = e.target.files[0]
    },
    async uploadImage() {
      const formData = new FormData()
      formData.append("image", this.selectedFile)

      await fetch("http://localhost/list-with-products/src/upload.php", {
        method: "POST",
        body: formData
      })

      this.fetchImages()
    },
    async fetchImages() {
      const res = await fetch("http://localhost/list-with-products/src/get_images.php")
      this.images = await res.json()
    },
    async deleteImage(id) {
      if (!confirm("Are you sure you want to delete this image?")) return;

      try {
        await fetch("http://localhost/list-with-products/src/delete_image.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ id })
        })
        this.fetchImages(); // Refresh after deletion
      } catch (err) {
        console.error("Error deleting image:", err)
      }
    }
  },

  mounted() {
    this.fetchImages()
  }
}
</script>
<style>
.image-box {
  margin: 10px;
  border: 1px solid #ccc;
  padding: 10px;
  display: inline-block;
}
</style>