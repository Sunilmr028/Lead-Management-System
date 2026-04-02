import Swal from 'sweetalert2'

const Toast = Swal.mixin({
  toast: true,
  position: 'top-right',
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.addEventListener('mouseenter', Swal.stopTimer)
    toast.addEventListener('mouseleave', Swal.resumeTimer)
  },
  customClass: {
    popup: 'rounded-xl border border-gray-100 shadow-2xl',
    title: 'text-sm font-semibold text-gray-800',
    timerProgressBar: 'bg-indigo-500'
  }
})

export const showAlert = (title, icon = 'success') => {
  Toast.fire({
    icon,
    title
  })
}

export const showConfirm = async (title, text, confirmButtonText = 'Yes, delete it!') => {
  return Swal.fire({
    title,
    text,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#4f46e5', // indigo-600
    cancelButtonColor: '#ef4444', // red-500
    confirmButtonText,
    customClass: {
        popup: 'rounded-2xl shadow-2xl border border-gray-100',
        title: 'text-xl font-bold text-gray-900',
        htmlContainer: 'text-gray-600',
        confirmButton: 'rounded-lg px-5 py-2.5 font-semibold',
        cancelButton: 'rounded-lg px-5 py-2.5 font-semibold'
    }
  })
}

export default {
  showAlert,
  showConfirm
}
