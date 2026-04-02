function submitUpdate() {
    if (window.confirm("Вы уверены в корректности данных?")) {
        const id = document.getElementById('id').value
        const name = document.getElementById('name').value
        const definition = document.getElementById('definition').value
        const price = document.getElementById('price').value
        const img = document.getElementById('img').files

        if (id === "") {
            alert("ВСЁ ФИГНЯ, ДАВАЙ ПО НОВОЙ")
            setTimeout(() => {
                window.location.replace("/")
            }, 2000)
            return
        }

        let f = new FormData()
        f.append("id", id)

        if (name !== "") {
            f.append("name", name)
        }

        if (definition !== "") {
            f.append("definition", definition)
        }

        if (!isNaN(price) || price !== "") {
            f.append("price", price)
        }

        if (img.length > 0) {
            f.append("image", img[0])
        }

        fetch('http://127.0.0.1:1111/api/edit', {
            body: f,
            method: 'PATCH'
        }).then(res => {
            if (res.status === 202) {
                setTimeout(() => {
                    window.location.replace("/")
                }, 1000)
            }

            if (res.status === 404) {
                alert("Такого объекта не существует!")
                setTimeout(() => {
                    window.location.replace("/")
                }, 1000)
            }
        })
            .catch(err => {
                alert("Проверьте консоль")
                console.log(err)
            })
    }
}