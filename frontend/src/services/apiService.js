import api from "@/lib/axios";

function createService(url) {
  return {
    getAll: (params) => api.get(url, { params }),
    getById: (id) => api.get(`${url}/${id}`),
    create: (data) => api.post(url, data),
    update: (id, data) => {
      if (data instanceof FormData) {
        data.append("_method", "PUT");
        return api.post(`${url}/${id}`, data);
      }
      return api.put(`${url}/${id}`, data);
    },
    remove: (id) => api.delete(`${url}/${id}`),
    getTrashed: (params) => api.get(`${url}/trashed`, { params }),
    restore: (id) => api.patch(`${url}/${id}/restore`),
    forceDelete: (id) => api.delete(`${url}/${id}/force`),
  };
}

export const productService = createService("/admin/products");
export const categoryService = createService("/admin/categories");
export const brandService = createService("/admin/brands");

export const catalogService = {
  getCategories: () => api.get("/categories"),
  getBrands: () => api.get("/brands"),
};