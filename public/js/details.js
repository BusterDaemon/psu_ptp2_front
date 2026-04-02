function submitDelete() {
    let id = document.getElementById('prdID').value
    if (window.confirm("Вы точно хотите это сделать?")) {
        var f = new FormData()
        f.append("id", id)
        fetch('http://127.0.0.1:1111/api/remove', {
            method: 'DELETE',
            body: f
        }).then(res => {
            if (res.status === 202) {
                setTimeout(() => {
                    window.location.replace("/")
                }, 1500)
            }

            if (res.status === 404) {
                alert("ИДИОТ! ТАКОГО ОБЪЕКТА НЕ СУЩЕСТВУЕТ!")
                setTimeout(() => {
                    window.location.replace('/')
                }, 1000)
            }
        })
            .catch(err => console.log(err))
    }
}