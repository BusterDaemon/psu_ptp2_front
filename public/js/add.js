function submitDetails() {
    if (window.confirm('Вы уверены, что хотите отправить эти сведения?')) {
        const name = document.getElementById('name').value
        const definition = document.getElementById('definition').value
        const price = document.getElementById('price').value
        const picture = document.getElementById('img').files

        let f = new FormData()

        if (name === "") {
            alert("Имя не может быть пустым!")
            return
        } else {
            f.append('name', name)
        }

        if (definition !== "") {
            f.append('definition', definition)
        }

        if (isNaN(price) || price === "") {
            alert("Стоимость указана неверно")
            return
        } else {
            f.append('price', price)
        }

        if (picture.length > 0) {
            f.append('image', picture[0])
        }

        fetch('http://127.0.0.1:1111/api/add', {
            body: f,
            method: 'POST'
        }).then(res => {
            if (res.status !== 202) {
                alert("Что-то пошло не так! Попробуйте повторить запрос!")
            } else {
                setTimeout(() => {
                    window.location.replace('/')
                }, 1500)
            }
        })
            .catch(err => {
                alert("Ошибка отправки. Проверьте содержимое консоли")
                console.log(err)
            })
    } else {
        alert("ТОЛЬКО ГОЙДА!")
        setTimeout(() => {
            window.location.replace('/')
        }, 1500)

    }
}