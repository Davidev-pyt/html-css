let valores = []
const addValor = x => {
valores.push([valores.length +1 , x])
}
const media = () => {
    let soma = 0
    for (x of valores) {
        soma += x[1]
        return soma / valores.length
    }
}
const drawBasic = () => {
    var data = new google.visualization.DataTable()
    data.addColumn('number', 'POS')
    data.addColumn('number', 'Y')
    data.addRows(valores)
    var options = {
        title: 'Gráfico de Valores',
        hAxis: { title: 'POS' }
    };
    var chart = new google.visualization.LineChart(document.getElementById('chart_div'))
    chart.draw(data, options)  
}