fetch("/dashboard", {
  headers: {
    "Content-Type": "application/json",
    "X-Requested-With": "XMLHttpRequest",
  },
})
  .then((response) => response.json())
  .then((data) => {
    for (const [key, value] of Object.entries(data)) {
      if (typeof value !== "object") {
        const field = document.getElementById(key);
        field.children[0].classList.add("d-none");
        field.innerHTML =
          key == "instagram"
            ? `<a href="https://instagram.com/${value}">${value}</a>`
            : value;
      }
    }

    const chartRegistrarGender = document.getElementById(
      "chart-registrar-gender"
    );

    const chartRegistrarClass = document.getElementById(
      "chart-registrar-class"
    );

    const chartRegistrationHistory = document.getElementById(
      "chart-registrar-history"
    );

    chartRegistrationHistory.nextElementSibling.classList.add("d-none");
    chartRegistrarClass.nextElementSibling.classList.add("d-none");

    new ApexCharts(chartRegistrarGender, {
      series: data.statistics.registrars.gender.series,
      labels: data.statistics.registrars.gender.labels,
      colors: ["#435ebe", "#55c6e8"],
      chart: {
        type: "donut",
        width: "100%",
        height: "350px",
      },
      legend: {
        position: "bottom",
      },
      plotOptions: {
        pie: {
          donut: {
            size: "30%",
          },
        },
      },
    }).render();

    new ApexCharts(chartRegistrarClass, {
      series: data.statistics.registrars.class.series,
      labels: data.statistics.registrars.class.labels,
      colors: [
        "#5ddab4",
        "#55c6e8",
        "#435ebe",
        "#ff7976",
        "#000140",
        "#9694ff",
        "#f7b736",
        "#f2f7ff",
      ],
      chart: {
        type: "donut",
        width: "100%",
        height: "350px",
      },
      legend: {
        position: "bottom",
      },
      plotOptions: {
        pie: {
          donut: {
            size: "30%",
          },
        },
      },
    }).render();

    new ApexCharts(chartRegistrationHistory, {
      annotations: {
        position: "back",
      },
      dataLabels: {
        enabled: false,
      },
      chart: {
        type: "bar",
        height: 300,
      },
      fill: {
        opacity: 1,
      },
      plotOptions: {},
      series: [
        {
          name: "Pendaftar",
          data: data.statistics.recruitments.series,
        },
      ],
      colors: "#435ebe",
      xaxis: {
        categories: data.statistics.recruitments.categories,
      },
      yaxis: {
        labels: {
          formatter: (value) => {
            return Math.floor(value);
          },
        },
      },
    }).render();
  });

var optionsEurope = {
  series: [
    {
      name: "series1",
      data: [310, 800, 600, 430, 540, 340, 605, 805, 430, 540, 340, 605],
    },
  ],
  chart: {
    height: 80,
    type: "area",
    toolbar: {
      show: false,
    },
  },
  colors: ["#5350e9"],
  stroke: {
    width: 2,
  },
  grid: {
    show: false,
  },
  dataLabels: {
    enabled: false,
  },
  xaxis: {
    type: "datetime",
    categories: [
      "2018-09-19T00:00:00.000Z",
      "2018-09-19T01:30:00.000Z",
      "2018-09-19T02:30:00.000Z",
      "2018-09-19T03:30:00.000Z",
      "2018-09-19T04:30:00.000Z",
      "2018-09-19T05:30:00.000Z",
      "2018-09-19T06:30:00.000Z",
      "2018-09-19T07:30:00.000Z",
      "2018-09-19T08:30:00.000Z",
      "2018-09-19T09:30:00.000Z",
      "2018-09-19T10:30:00.000Z",
      "2018-09-19T11:30:00.000Z",
    ],
    axisBorder: {
      show: false,
    },
    axisTicks: {
      show: false,
    },
    labels: {
      show: false,
    },
  },
  show: false,
  yaxis: {
    labels: {
      show: false,
    },
  },
  tooltip: {
    x: {
      format: "dd/MM/yy HH:mm",
    },
  },
};

let optionsAmerica = {
  ...optionsEurope,
  colors: ["#008b75"],
};
let optionsIndonesia = {
  ...optionsEurope,
  colors: ["#dc3545"],
};

var chartEurope = new ApexCharts(
  document.querySelector("#chart-europe"),
  optionsEurope
);
var chartAmerica = new ApexCharts(
  document.querySelector("#chart-america"),
  optionsAmerica
);
var chartIndonesia = new ApexCharts(
  document.querySelector("#chart-indonesia"),
  optionsIndonesia
);

chartIndonesia.render();
chartAmerica.render();
chartEurope.render();
