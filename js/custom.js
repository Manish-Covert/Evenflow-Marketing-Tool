let efmrktng_map = [];
let efmrktng_marker = [];
let efmrktng_radarChart;
jQuery(document).ready(function ($) {
  jQuery('.efmrktng_form input[name="address"]').on("keypress", function (e) {
    if (e.keyCode == 13) {
      // Cancel the default action on keypress event
      e.preventDefault();
      var cform = jQuery(this).closest("fieldset");
      cform.find(".next.action-button").trigger("click");
    }
  });

  $(".arrow-btn").click(function (e) {
    $(this).closest("fieldset").find(".next").trigger("click");
  });

  $(".start-wizard").click(function (e) {
    $(this).closest("fieldset").find(".next").trigger("click");
  });

  $(".efmrktng_form .box").click(function () {
    var radio_box = $(this).parent().parent();
    if ($(this).find('input[type="checkbox"]').prop("checked") == true) {
      $(this).find('input[type="checkbox"]').prop("checked", false);
      $(this).removeClass("active");
    } else {
      $(this).find('input[type="checkbox"]').prop("checked", true);
      $(this).addClass("active");
    }
  });

  $('.efmrktng_form input[name="communication_method"]').click(function () {
    if ($(this).val() == "Call me") {
      $(".efmrktng_form .communication_details").attr("placeholder", "Phone");
    } else if ($(this).val() == "I want a link to a virtual meeting") {
      $(".efmrktng_form .communication_details").attr("placeholder", "Email");
    } else if ($(this).val() == "I want to meet in person") {
      $(".efmrktng_form .communication_details").attr("placeholder", "Enter home address for in person meeting");
    }
  });

  $(".efmrktng_form .check-box").click(function () {
    var radio_box = $(this).parent().parent();
    if ($(this).find('input[type="checkbox"]').prop("checked") == true) {
      $(this).find('input[type="checkbox"]').prop("checked", false);
      $(this).removeClass("active");
    } else {
      $(this).find('input[type="checkbox"]').prop("checked", true);
      $(this).addClass("active");
    }
  });

  $(".efmrktng_form_wrapper .datepicker").datepicker({
    minDate: "today",
  });

  $(".efmrktng_form_wrapper .timepicker").timepicker({
    timeFormat: "h:mm p",
    interval: 15,
    minTime: "10",
    maxTime: "6:00pm",
    defaultTime: "11",
    startTime: "10:00",
    dynamic: false,
    dropdown: true,
    scrollbar: true,
  });

  jQuery('.efmrktng_form_wrapper input[name="phone"]').usPhoneFormat({
    format: "(xxx) xxx-xxxx",
  });
  var current_fs, next_fs, previous_fs; //fieldsets
  var opacity;
  $.validator.messages.required = "This field is mandatory.";
  function efmrktng_validateForm(formID) {
    var v = jQuery("#" + formID).validate({
      onkeyup: false,
      //onfocusout: false,
      rules: {
        first_name: {
          required: true,
        },
        last_name: {
          required: true,
        },
        email: {
          required: true,
          email: true,
        },
        organization: {
          required: true,
        },
        phone: {
          required: true,
        },
        year_in_industry: {
          required: true,
        },
        how_long_in_current_role: {
          required: true,
        },
        age: {
          required: true,
        },
        ques1: {
          required: true,
        },
        ques2: {
          required: true,
        },
        ques3: {
          required: true,
        },
        ques4: {
          required: true,
        },
        ques5: {
          required: true,
        },
        ques6: {
          required: true,
        },
        ques7: {
          required: true,
        },
        ques8: {
          required: true,
        },
        ques9: {
          required: true,
        },
        ques10: {
          required: true,
        },
        ques11: {
          required: true,
        },
        ques12: {
          required: true,
        },
        ques13: {
          required: true,
        },
        ques14: {
          required: true,
        },
        ques15: {
          required: true,
        },
        ques16: {
          required: true,
        },
        ques17: {
          required: true,
        },
        ques18: {
          required: true,
        },
        ques19: {
          required: true,
        },
        ques20: {
          required: true,
        },
        ques21: {
          required: true,
        },
        ques22: {
          required: true,
        },
        ques23: {
          required: true,
        },
        ques24: {
          required: true,
        },
        ques25: {
          required: true,
        },
        ques26: {
          required: true,
        },
        ques27: {
          required: true,
        },
        ques28: {
          required: true,
        },
      },
      errorElement: "span",
      errorClass: "help-inline-error",
      errorPlacement: function (error, element) {
        if (element.attr("type") === "radio") {
          error.insertAfter(".efmrktng-list");
        } else {
          error.insertAfter(element);
        }
      },
      messages: {},
      submitHandler: function (form) {},
    });
    return v;
  }

  function efmrktng_submitQuote(cform, fcount = "") {
    jQuery(cform).find(".next.action-button").prop("disabled", true);
    //jQuery(cform).find(".next.action-button").text("Please Wait...");

    var formData = new FormData();
    formData.append("quote_id", $(cform).find("input[name='efmrktng_quote_id']").val());
    formData.append("efmrktng_lead_source", $(cform).find("input[name='efmrktng_lead_source']").val());

    /*if ($(cform).find("input[name='acknowledge']:checked").length > 0) {
      formData.append("acknowledge", $(cform).find("input[name='acknowledge']:checked").val());
    }*/
    formData.append("ques1", $(cform).find("input[name='ques1']:checked").val());
    formData.append("ques2", $(cform).find("input[name='ques2']:checked").val());
    formData.append("ques3", $(cform).find("input[name='ques3']:checked").val());
    formData.append("ques4", $(cform).find("input[name='ques4']:checked").val());
    formData.append("ques5", $(cform).find("input[name='ques5']:checked").val());
    formData.append("ques6", $(cform).find("input[name='ques6']:checked").val());
    formData.append("ques7", $(cform).find("input[name='ques7']:checked").val());
    formData.append("ques8", $(cform).find("input[name='ques8']:checked").val());
    formData.append("ques9", $(cform).find("input[name='ques9']:checked").val());
    formData.append("ques10", $(cform).find("input[name='ques10']:checked").val());
    formData.append("ques11", $(cform).find("input[name='ques11']:checked").val());
    formData.append("ques12", $(cform).find("input[name='ques12']:checked").val());
    formData.append("ques13", $(cform).find("input[name='ques13']:checked").val());
    formData.append("ques14", $(cform).find("input[name='ques14']:checked").val());
    formData.append("ques15", $(cform).find("input[name='ques15']:checked").val());
    formData.append("ques16", $(cform).find("input[name='ques16']:checked").val());
    formData.append("ques17", $(cform).find("input[name='ques17']:checked").val());
    formData.append("ques18", $(cform).find("input[name='ques18']:checked").val());
    formData.append("ques19", $(cform).find("input[name='ques19']:checked").val());
    formData.append("ques20", $(cform).find("input[name='ques20']:checked").val());
    formData.append("ques21", $(cform).find("input[name='ques21']:checked").val());
    formData.append("ques22", $(cform).find("input[name='ques22']:checked").val());
    formData.append("ques23", $(cform).find("input[name='ques23']:checked").val());
    formData.append("ques24", $(cform).find("input[name='ques24']:checked").val());
    formData.append("ques25", $(cform).find("input[name='ques25']:checked").val());
    formData.append("ques26", $(cform).find("input[name='ques26']:checked").val());
    formData.append("ques27", $(cform).find("input[name='ques27']:checked").val());
    formData.append("ques28", $(cform).find("input[name='ques28']:checked").val());
    formData.append("technology_generation", $(cform).find("input[name='technology_generation']:checked").val());
    formData.append("first_name", $(cform).find("input[name='first_name']").val());
    formData.append("last_name", $(cform).find("input[name='last_name']").val());
    formData.append("title", $(cform).find("input[name='title']").val());
    formData.append("organization", $(cform).find("input[name='organization']").val());
    formData.append("year_in_industry", $(cform).find("select[name='year_in_industry']").val());
    formData.append("how_long_in_current_role", $(cform).find("select[name='how_long_in_current_role']").val());
    formData.append("age", $(cform).find("select[name='age']").val());
    formData.append("efmrktng_process_score", $(cform).find("input[name='efmrktng_process_score']").val());
    formData.append("efmrktng_people_score", $(cform).find("input[name='efmrktng_people_score']").val());
    formData.append("efmrktng_total_score", $(cform).find("input[name='efmrktng_total_score']").val());
    formData.append("efmrktng_personal_info", $(cform).find("input[name='efmrktng_personal_info']").val());
    formData.append("phone", $(cform).find("input[name='phone']").val());
    formData.append("email", $(cform).find("input[name='email']").val());
    formData.append("gclid", $(cform).find("input[name='gclid']").val());
    formData.append("msclkid", $(cform).find("input[name='msclkid']").val());
    formData.append("fbclid", $(cform).find("input[name='fbclid']").val());
    formData.append("utm_source", $(cform).find("input[name='utm_source']").val());
    formData.append("utm_medium", $(cform).find("input[name='utm_medium']").val());
    formData.append("utm_campaign", $(cform).find("input[name='utm_campaign']").val());
    formData.append("utm_term", $(cform).find("input[name='utm_term']").val());
    formData.append("utm_content", $(cform).find("input[name='utm_content']").val());
    formData.append("ad_id", $(cform).find("input[name='ad_id']").val());
    formData.append("ad_set_name", $(cform).find("input[name='ad_set_name']").val());
    formData.append("campaign_id", $(cform).find("input[name='campaign_id']").val());
    formData.append("PROLIFIC_PID", $(cform).find("input[name='PROLIFIC_PID']").val());
    formData.append("STUDY_ID", $(cform).find("input[name='STUDY_ID']").val());
    formData.append("SESSION_ID", $(cform).find("input[name='SESSION_ID']").val());

    formData.append("action", "efmrktng_submit_quote");
    /*if (fcount == "submit1") {
      formData.append("submit1", true);
      
      formData.append("chart_data", JSON.stringify(chart_data));
    }

    if (fcount == "research") {
      formData.append("research", true);
    }*/
    if (fcount == "final") {
      formData.append("final_step", true);
    }

    $.ajax({
      url: efmrktng_ajax_object.ajax_url,
      type: "POST",
      dataType: "json",
      contentType: false,
      processData: false,
      data: formData,
      success: function (response) {
        if (response.result == "true") {
          $(cform).find(".efmrktng_quote_id").val(response.quote_id);
          $(cform).find(".efmrktng_ghl_id").val(response.ghl_contact_id);
          jQuery(cform).find(".next.action-button").prop("disabled", false);
          $(cform).find(".loader").addClass("hidden");
          //jQuery(cform).find(".next.action-button").text("Next");
          /*if (fcount == "final") {
            $(cform).find(".final-step").trigger("click");
            $(cform).find("fieldset.step8").find(".loader").addClass("hidden");
          }*/
        } else {
          $(cform).find("p.msg").html("Something went wrong.");
          /*if (fcount == "final") {
            $(cform).find("fieldset.step8").find(".loader").addClass("hidden");
          }*/
        }
      },
    });
  }

  function efmrktng_applyMarquiseSmoothing(scores, smoothValue = 0.3) {
    const max = Math.max(...scores);
    const maxIndices = scores.map((v, i) => (v === max ? i : -1)).filter((i) => i !== -1);
    const n = scores.length;

    if (max > 0 && maxIndices.length === 1) {
      const i = maxIndices[0];
      const prev = (i - 1 + n) % n;
      const next = (i + 1) % n;

      scores[prev] = Math.max(scores[prev], smoothValue);
      scores[next] = Math.max(scores[next], smoothValue);
    }

    return scores;
  }

  $(document).on("click", ".efmrktng_form_wrapper .next", function () {
    var cform = $(this).closest(".efmrktng_form");
    var v = efmrktng_validateForm(cform.attr("id"));
    if (v.form()) {
      current_fs = $(this).closest("fieldset");
      next_fs = $(this).closest("fieldset").next();
      var cform = $(this).closest(".efmrktng_form");

      var health_issues = [];
      jQuery.each(cform.find("input[name='health_issue[]']:checked"), function () {
        health_issues.push(jQuery(this).val());
      });
      if (next_fs.hasClass("step3") || next_fs.hasClass("Ques1")) {
        $(cform).find("fieldset.step2").find(".loader").removeClass("hidden");
        efmrktng_submitQuote(cform);
      }
      if (next_fs.hasClass("step6")) {
        efmrktng_submitQuote(cform);
        var chart_data = efmrktng_count_score(cform);
      }
      if (next_fs.hasClass("step7")) {
        efmrktng_submitQuote(cform);
      }
      if (next_fs.hasClass("step8")) {
        const $link = jQuery(cform).find(".schedule-consultation-btn");
        const baseHref = $link.attr("href");

        // Parse existing URL
        const url = new URL(baseHref, window.location.origin);

        // Collect form values
        const inputs = {
          contact_id: jQuery(cform).find(".efmrktng_ghl_id").val(),
          first_name: jQuery(cform).find('input[name="first_name"]').val(),
          last_name: jQuery(cform).find('input[name="last_name"]').val(),
          email: jQuery(cform).find('input[name="email"]').val(),
          phone: jQuery(cform).find('input[name="phone"]').val(),
        };

        // Update query params
        Object.entries(inputs).forEach(([key, value]) => {
          if (value) {
            url.searchParams.set(key, value); // add or update
          } else {
            url.searchParams.delete(key); // remove if empty
          }
        });

        // Update link href
        $link.attr("href", url.toString());
      }

      //Add Class Active
      next_fs.show();
      current_fs.hide();
    }
  });

  $(".efmrktng_form_wrapper .previous").click(function () {
    current_fs = $(this).closest("fieldset");
    previous_fs = $(this).closest("fieldset").prev();
    var cform = $(this).closest(".efmrktng_form");
    previous_fs.show();
    //Remove class active

    current_fs.hide();
  });
  $(".efmrktng_form_wrapper .schedule-cosultation-btn").click(function () {
    $(this).closest("fieldset").find(".next.action-button").trigger("click");
  });
  $(".efmrktng_form_wrapper .radio-group .radio").click(function () {
    $(this).parent().find(".radio").removeClass("selected");
    $(this).addClass("selected");
  });
  $(".submit").click(function () {
    return false;
  });

  // --- Edit these target points (x, y) / bubble radius / color as needed ---
  const efmrktng_values = {
    Learning: { x: -7, y: 15, r: 5, color: "rgba(255,205,86,0.85)" },
    Driving: { x: 15, y: 6.2, r: 5, color: "rgba(54,162,235,0.85)" },
    Reacting: { x: -15, y: -7, r: 5, color: "rgba(255,99,132,0.85)" },
    Improving: { x: 7, y: -15, r: 5, color: "rgba(75,192,192,0.85)" },
  };
  // -----------------------------------------------------------------------

  // Build datasets
  const datasets = Object.keys(efmrktng_values).map((label) => {
    const v = efmrktng_values[label];
    return {
      label,
      data: [{ x: v.x, y: v.y, r: v.r }],
      backgroundColor: v.color,
      borderColor: v.color.replace(/rgba\(([^,]+),([^,]+),([^,]+),([^)]+)\)/, "rgba($1,$2,$3,1)"),
      borderWidth: 1,
    };
  });

  // scale bounds (include 0) and padding
  /*const efmrktng_allX = Object.values(efmrktng_values)
    .map((v) => v.x)
    .concat([0]);
  const efmrktng_allY = Object.values(efmrktng_values)
    .map((v) => v.y)
    .concat([0]);
  const efmrktng_minX = Math.min(...efmrktng_allX),
    efmrktng_maxX = Math.max(...efmrktng_allX);
  const efmrktng_minY = Math.min(...efmrktng_allY),
    efmrktng_maxY = Math.max(...efmrktng_allY);
  const efmrktng_padX = Math.max((efmrktng_maxX - efmrktng_minX) * 0.8, 0.1);
  const efmrktng_padY = Math.max((efmrktng_maxY - efmrktng_minY) * 0.8, 0.1);
*/
  const efmrktng_ctx = document.getElementById("efmrktng_chart").getContext("2d");

  // helper: create rounded-rect path that handles negative width/height
  function efmrktng_roundedRectPath(ctx, x, y, w, h, r) {
    // convert negative width/height into positive dims at the correct origin
    if (w < 0) {
      x += w;
      w = Math.abs(w);
    }
    if (h < 0) {
      y += h;
      h = Math.abs(h);
    }
    r = Math.max(0, r);
    const radius = Math.min(r, w / 2, h / 2);

    ctx.moveTo(x + radius, y);
    ctx.lineTo(x + w - radius, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + radius);
    ctx.lineTo(x + w, y + h - radius);
    ctx.quadraticCurveTo(x + w, y + h, x + w - radius, y + h);
    ctx.lineTo(x + radius, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - radius);
    ctx.lineTo(x, y + radius);
    ctx.quadraticCurveTo(x, y, x + radius, y);
  }

  // plugin: draw rounded highlight area from origin to each dataset point
  const efmrktng_originRoundedPlugin = {
    id: "originRounded",
    beforeDatasetsDraw(chart, args, options) {
      const { ctx, chartArea, scales } = chart;
      const xScale = scales.x,
        yScale = scales.y;
      const originPx = {
        x: xScale.getPixelForValue(0),
        y: yScale.getPixelForValue(0),
      };

      ctx.save();

      // plugin options with defaults
      const radius = (options && options.radius) || 18; // corner radius in px
      const fillAlpha = (options && options.fillAlpha) ?? 0.14;
      const strokeAlpha = (options && options.strokeAlpha) ?? 0.28;
      const dash = (options && options.dash) || [6, 6];

      chart.data.datasets.forEach((ds) => {
        if (!ds.data || !ds.data.length) return;
        const p = ds.data[0];
        const tx = xScale.getPixelForValue(p.x);
        const ty = yScale.getPixelForValue(p.y);

        // if target is completely outside, skip
        if (tx < chartArea.left - 60 || tx > chartArea.right + 60 || ty < chartArea.top - 60 || ty > chartArea.bottom + 60) {
          return;
        }

        // rectangle from origin -> target (pixel coords)
        const rx = originPx.x;
        const ry = originPx.y;
        const rw = tx - originPx.x; // may be negative
        const rh = ty - originPx.y; // may be negative

        // draw rounded rect
        ctx.beginPath();
        efmrktng_roundedRectPath(ctx, rx, ry, rw, rh, radius);
        ctx.closePath();

        ctx.globalAlpha = fillAlpha;
        ctx.fillStyle = ds.backgroundColor || "rgba(0,0,0,0.12)";
        ctx.fill();

        ctx.globalAlpha = strokeAlpha;
        ctx.lineWidth = 1;
        ctx.strokeStyle = ds.borderColor || ds.backgroundColor || "rgba(0,0,0,0.25)";
        ctx.stroke();

        // dashed line from origin -> target
        ctx.beginPath();
        ctx.setLineDash(dash);
        ctx.lineWidth = 1.25;
        ctx.strokeStyle = ds.borderColor || ds.backgroundColor || "rgba(0,0,0,0.25)";
        ctx.moveTo(originPx.x, originPx.y);
        ctx.lineTo(tx, ty);
        ctx.stroke();
        ctx.setLineDash([]);
      });

      ctx.restore();
    },
  };

  // Chart config
  const efmrktng_config = {
    type: "bubble",
    data: { datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      layout: {
        padding: efmrktng_getPadding(),
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label(context) {
              const d = context.raw;
              return `${context.dataset.label}: (${d.x}, ${d.y})`;
            },
          },
        },
        // plugin options
        originRounded: {
          radius: 1, // corner rounding (px) — tweak here
          fillAlpha: 0.0, // opacity for the fill
          strokeAlpha: 0.1,
          dash: [100, 100],
        },
      },
      scales: {
        x: {
          type: "linear",
          position: "bottom",
          min: -40,
          max: 40,
          grid: { color: (ctx) => (ctx.tick.value === 0 ? "#000" : "#e6e6e6") },
          ticks: { stepSize: 5 },
        },
        y: {
          type: "linear",
          min: -40,
          max: 40,
          grid: { color: (ctx) => (ctx.tick.value === 0 ? "#000" : "#e6e6e6") },
          ticks: { stepSize: 5 },
        },
      },
    },
    plugins: [efmrktng_originRoundedPlugin],
  };

  function efmrktng_getPadding() {
    if (window.innerWidth < 768) {
      return { top: 0, right: 0, bottom: 0, left: 0 }; // mobile
    }
    return { top: 80, right: 40, bottom: 80, left: 5 }; // desktop
  }

  // Update on window resize
  window.addEventListener("resize", () => {
    efmrktng_myChart.options.layout.padding = efmrktng_getPadding();
    efmrktng_myChart.options.plugins.legend.labels.padding = window.innerWidth < 768 ? 8 : 20;
    efmrktng_myChart.update();
  });

  const efmrktng_myChart = new Chart(efmrktng_ctx, efmrktng_config);
  // Example: update values programmatically:
  function efmrktng_updateValues(newValues) {
    Object.keys(newValues).forEach((k, i) => {
      const ds = efmrktng_myChart.data.datasets[i];
      console.log(ds);
      ds.data[0].x = newValues[k].x;
      ds.data[0].y = newValues[k].y;
      ds.data[0].r = newValues[k].r || ds.data[0].r;
      ds.backgroundColor = newValues[k].color || ds.backgroundColor;
      ds.borderColor = (newValues[k].color || ds.backgroundColor).replace(/rgba\(([^,]+),([^,]+),([^,]+),([^)]+)\)/, "rgba($1,$2,$3,1)");
    });
    // recompute scales if you want, then:
    efmrktng_myChart.update();
  }

  var efmrktng_answerMap = {};

  $.ajax({
    url: efmrktng_ajax_object.ajax_url,
    type: "POST",
    dataType: "json",
    data: { action: "efmrktng_get_questions" },
    success: function (response) {
      if (response.success && response.data) {
        efmrktng_answerMap = response.data;
        console.log("Questions Loaded:", efmrktng_answerMap);

        // Example: Access data like this
        // console.log(efmrktngQuestions.ques1["Basic email and phone systems"].score);
      } else {
        console.error("No questions found or format invalid.");
      }
    },
    error: function (xhr, status, error) {
      console.error("AJAX error:", error);
    },
  });

  /*const efmrktng_answerMap = {
    ques1: {
      "Basic email and phone systems": {
        score: 1,
        flow: "Reacting",
        index: "Technology",
      },
      "Cloud-based messaging platforms (Teams, Slack, etc.)": {
        score: 2,
        flow: "Learning",
        index: "Technology",
      },
      "Integrated digital workplace tools (CRM, ERP with comms features)": {
        score: 4,
        flow: "Improving",
        index: "Technology",
      },
      "AI-driven platforms that automate routing and responses": {
        score: 5,
        flow: "Driving",
        index: "Technology",
      },
    },
    ques2: {
      "Desktop-only": {
        score: 1,
        flow: "Reacting",
        index: "Technology",
      },
      "Desktop and mobile (limited functionality)": {
        score: 2,
        flow: "Learning",
        index: "Technology",
      },
      "Fully mobile-optimized apps": {
        score: 4,
        flow: "Improving",
        index: "Technology",
      },
      "Cloud-native, device-agnostic platforms": {
        score: 5,
        flow: "Driving",
        index: "Technology",
      },
    },
    ques3: {
      "Mostly phone and email": {
        score: 1,
        flow: "Reacting",
        index: "Technology",
      },
      "Some digital portals or apps": {
        score: 2,
        flow: "Learning",
        index: "Technology",
      },
      "Majority handled through digital systems": {
        score: 4,
        flow: "Improving",
        index: "Technology",
      },
      "Nearly all communication is automated/digital": {
        score: 5,
        flow: "Driving",
        index: "Technology",
      },
    },
    ques4: {
      "Not used": {
        score: 1,
        flow: "Reacting",
        index: "Technology",
      },
      "Used in a limited way (FAQs, support)": {
        score: 2,
        flow: "Learning",
        index: "Technology",
      },
      "Integrated into customer interactions": {
        score: 4,
        flow: "Improving",
        index: "Technology",
      },
      "Fully embedded into both internal and external communications": {
        score: 5,
        flow: "Driving",
        index: "Technology",
      },
    },
    ques5: {
      "Standalone tools (no integration)": {
        score: 1,
        flow: "Reacting",
        index: "Technology",
      },
      "Some point-to-point integrations": {
        score: 2,
        flow: "Learning",
        index: "Technology",
      },
      "Connected through middleware/APIs": {
        score: 4,
        flow: "Improving",
        index: "Technology",
      },
      "Fully unified communication ecosystem": {
        score: 5,
        flow: "Driving",
        index: "Technology",
      },
    },
    ques6: {
      "Rarely or never": {
        score: 1,
        flow: "Reacting",
        index: "Technology",
      },
      "Every few years": {
        score: 2,
        flow: "Learning",
        index: "Technology",
      },
      Annually: {
        score: 4,
        flow: "Improving",
        index: "Technology",
      },
      "Continuous updates and improvements": {
        score: 5,
        flow: "Driving",
        index: "Technology",
      },
    },
    ques7: {
      "Not automated": {
        score: 1,
        flow: "Reacting",
        index: "Technology",
      },
      "Some automation for scheduling": {
        score: 2,
        flow: "Learning",
        index: "Technology",
      },
      "Broad automation in select workflows": {
        score: 4,
        flow: "Improving",
        index: "Technology",
      },
      "End-to-end automated across most workflows": {
        score: 5,
        flow: "Driving",
        index: "Technology",
      },
    },
    ques8: {
      "Not consistently tracked": {
        score: 1,
        flow: "Reacting",
        index: "Data",
      },
      "Stored manually (emails, notes)": {
        score: 2,
        flow: "Learning",
        index: "Data",
      },
      "Logged in systems (CRM, ticketing)": {
        score: 4,
        flow: "Improving",
        index: "Data",
      },
      "Automatically captured and analyzed in real time": {
        score: 5,
        flow: "Driving",
        index: "Data",
      },
    },
    ques9: {
      "Incomplete and inconsistent": {
        score: 1,
        flow: "Reacting",
        index: "Data",
      },
      "Somewhat accurate but siloed": {
        score: 2,
        flow: "Learning",
        index: "Data",
      },
      "Generally accurate with occasional gaps": {
        score: 4,
        flow: "Improving",
        index: "Data",
      },
      "Highly reliable and continuously validated": {
        score: 5,
        flow: "Driving",
        index: "Data",
      },
    },
    ques10: {
      "Not possible": {
        score: 1,
        flow: "Reacting",
        index: "Data",
      },
      "Requires manual reporting": {
        score: 2,
        flow: "Learning",
        index: "Data",
      },
      "Available through dashboards": {
        score: 4,
        flow: "Improving",
        index: "Data",
      },
      "Real-time insights with predictive analytics": {
        score: 5,
        flow: "Driving",
        index: "Data",
      },
    },
    ques11: {
      "Informally (conversations, emails)": {
        score: 1,
        flow: "Reacting",
        index: "Data",
      },
      "Manually via surveys": {
        score: 2,
        flow: "Learning",
        index: "Data",
      },
      "Digital forms or portals": {
        score: 4,
        flow: "Improving",
        index: "Data",
      },
      "Automated sentiment analysis and feedback loops": {
        score: 5,
        flow: "Driving",
        index: "Data",
      },
    },
    ques12: {
      "Rarely shared": {
        score: 1,
        flow: "Reacting",
        index: "Data",
      },
      "Shared by request": {
        score: 2,
        flow: "Learning",
        index: "Data",
      },
      "Shared regularly via reports": {
        score: 4,
        flow: "Improving",
        index: "Data",
      },
      "Seamlessly available through shared platforms": {
        score: 5,
        flow: "Driving",
        index: "Data",
      },
    },
    ques13: {
      "No clear policies": {
        score: 1,
        flow: "Reacting",
        index: "Data",
      },
      "Basic protections (passwords, standard email security)": {
        score: 2,
        flow: "Learning",
        index: "Data",
      },
      "Advanced protections (encryption, monitoring)": {
        score: 4,
        flow: "Improving",
        index: "Data",
      },
      "Proactive, audited, policy-driven protection": {
        score: 5,
        flow: "Driving",
        index: "Data",
      },
    },
    ques14: {
      "Not at all": {
        score: 1,
        flow: "Reacting",
        index: "Data",
      },
      "Occasionally, reactively": {
        score: 2,
        flow: "Learning",
        index: "Data",
      },
      "Regularly through structured reviews": {
        score: 4,
        flow: "Improving",
        index: "Data",
      },
      "Continuously through AI-driven recommendations": {
        score: 5,
        flow: "Driving",
        index: "Data",
      },
    },
    ques15: {
      "Not a focus": {
        score: 1,
        flow: "Reacting",
        index: "Strategy",
      },
      "Considered, but not prioritized": {
        score: 2,
        flow: "Learning",
        index: "Strategy",
      },
      "Important in most areas": {
        score: 4,
        flow: "Improving",
        index: "Strategy",
      },
      "Core to business model and operations": {
        score: 5,
        flow: "Driving",
        index: "Strategy",
      },
    },
    ques16: {
      "No clear ownership": {
        score: 1,
        flow: "Reacting",
        index: "Strategy",
      },
      "Individual departments": {
        score: 2,
        flow: "Learning",
        index: "Strategy",
      },
      "Centralized leadership (IT, marketing, etc.)": {
        score: 4,
        flow: "Improving",
        index: "Strategy",
      },
      "Shared, with alignment across leadership and teams": {
        score: 5,
        flow: "Driving",
        index: "Strategy",
      },
    },
    ques17: {
      "Not measured": {
        score: 1,
        flow: "Reacting",
        index: "Strategy",
      },
      "Occasionally considered": {
        score: 2,
        flow: "Learning",
        index: "Strategy",
      },
      "Regularly tracked": {
        score: 4,
        flow: "Improving",
        index: "Strategy",
      },
      "Integrated into strategic KPIs": {
        score: 5,
        flow: "Driving",
        index: "Strategy",
      },
    },
    ques18: {
      "Not aligned": {
        score: 1,
        flow: "Reacting",
        index: "Strategy",
      },
      "Somewhat aligned": {
        score: 2,
        flow: "Learning",
        index: "Strategy",
      },
      "Mostly aligned": {
        score: 4,
        flow: "Improving",
        index: "Strategy",
      },
      "Fully aligned and measured": {
        score: 5,
        flow: "Driving",
        index: "Strategy",
      },
    },
    ques19: {
      "No plans in place": {
        score: 1,
        flow: "Reacting",
        index: "Strategy",
      },
      "Reactive, ad hoc solutions": {
        score: 2,
        flow: "Learning",
        index: "Strategy",
      },
      "Some scalable systems": {
        score: 4,
        flow: "Improving",
        index: "Strategy",
      },
      "Fully scalable, automated by design": {
        score: 5,
        flow: "Driving",
        index: "Strategy",
      },
    },
    ques20: {
      None: {
        score: 1,
        flow: "Reacting",
        index: "Strategy",
      },
      Limited: {
        score: 2,
        flow: "Learning",
        index: "Strategy",
      },
      "Strong but inconsistent": {
        score: 4,
        flow: "Improving",
        index: "Strategy",
      },
      "Consistent and proactive": {
        score: 5,
        flow: "Driving",
        index: "Strategy",
      },
    },
    ques21: {
      "Not at all": {
        score: 1,
        flow: "Reacting",
        index: "Strategy",
      },
      Occasionally: {
        score: 2,
        flow: "Learning",
        index: "Strategy",
      },
      Regularly: {
        score: 4,
        flow: "Improving",
        index: "Strategy",
      },
      "Continuously with best-in-class comparisons": {
        score: 5,
        flow: "Driving",
        index: "Strategy",
      },
    },
    ques22: {
      None: {
        score: 1,
        flow: "Reacting",
        index: "Policy",
      },
      "Basic etiquette guidelines": {
        score: 2,
        flow: "Learning",
        index: "Policy",
      },
      "Formal digital communication policies": {
        score: 4,
        flow: "Improving",
        index: "Policy",
      },
      "Dynamic policies that evolve with tools and needs": {
        score: 5,
        flow: "Driving",
        index: "Policy",
      },
    },
    ques23: {
      Rarely: {
        score: 1,
        flow: "Reacting",
        index: "Policy",
      },
      Sometimes: {
        score: 2,
        flow: "Learning",
        index: "Policy",
      },
      Usually: {
        score: 4,
        flow: "Improving",
        index: "Policy",
      },
      "Always, with monitoring and support": {
        score: 5,
        flow: "Driving",
        index: "Policy",
      },
    },
    ques24: {
      "No standardization": {
        score: 1,
        flow: "Reacting",
        index: "Policy",
      },
      "Some teams use shared tools": {
        score: 2,
        flow: "Learning",
        index: "Policy",
      },
      "Most teams aligned": {
        score: 4,
        flow: "Improving",
        index: "Policy",
      },
      "Fully standardized and integrated": {
        score: 5,
        flow: "Driving",
        index: "Policy",
      },
    },
    ques25: {
      "Ad hoc, with risk of leaks": {
        score: 1,
        flow: "Reacting",
        index: "Policy",
      },
      "Basic encryption or safeguards": {
        score: 2,
        flow: "Learning",
        index: "Policy",
      },
      "Secure processes in place": {
        score: 4,
        flow: "Improving",
        index: "Policy",
      },
      "Proactive monitoring, training, and enforcement": {
        score: 5,
        flow: "Driving",
        index: "Policy",
      },
    },
    ques26: {
      "No measures taken": {
        score: 1,
        flow: "Reacting",
        index: "Policy",
      },
      "Some accommodations by request": {
        score: 2,
        flow: "Learning",
        index: "Policy",
      },
      "Inclusive practices in most tools": {
        score: 4,
        flow: "Improving",
        index: "Policy",
      },
      "Accessibility built into all systems": {
        score: 5,
        flow: "Driving",
        index: "Policy",
      },
    },
    ques27: {
      "No training provided": {
        score: 1,
        flow: "Reacting",
        index: "Policy",
      },
      "Informal peer support": {
        score: 2,
        flow: "Learning",
        index: "Policy",
      },
      "Formal periodic training": {
        score: 4,
        flow: "Improving",
        index: "Policy",
      },
      "Ongoing, role-based, and adaptive training": {
        score: 5,
        flow: "Driving",
        index: "Policy",
      },
    },
    ques28: {
      "No plan in place": {
        score: 1,
        flow: "Reacting",
        index: "Policy",
      },
      "Reactive response only": {
        score: 2,
        flow: "Learning",
        index: "Policy",
      },
      "Documented response processes": {
        score: 4,
        flow: "Improving",
        index: "Policy",
      },
      "Proactive prevention and rapid recovery systems": {
        score: 5,
        flow: "Driving",
        index: "Policy",
      },
    },
  };*/

  function efmrktng_count_score(cform) {
    // Mapping based on your "Assessment Key" sheet
    var ques1 = $(cform).find("input[name='ques1']:checked").val();
    var ques2 = $(cform).find("input[name='ques2']:checked").val();
    var ques3 = $(cform).find("input[name='ques3']:checked").val();
    var ques4 = $(cform).find("input[name='ques4']:checked").val();
    var ques5 = $(cform).find("input[name='ques5']:checked").val();
    var ques6 = $(cform).find("input[name='ques6']:checked").val();
    var ques7 = $(cform).find("input[name='ques7']:checked").val();
    var ques8 = $(cform).find("input[name='ques8']:checked").val();
    var ques9 = $(cform).find("input[name='ques9']:checked").val();
    var ques10 = $(cform).find("input[name='ques10']:checked").val();
    var ques11 = $(cform).find("input[name='ques11']:checked").val();
    var ques12 = $(cform).find("input[name='ques12']:checked").val();
    var ques13 = $(cform).find("input[name='ques13']:checked").val();
    var ques14 = $(cform).find("input[name='ques14']:checked").val();
    var ques15 = $(cform).find("input[name='ques15']:checked").val();
    var ques16 = $(cform).find("input[name='ques16']:checked").val();
    var ques17 = $(cform).find("input[name='ques17']:checked").val();
    var ques18 = $(cform).find("input[name='ques18']:checked").val();
    var ques19 = $(cform).find("input[name='ques19']:checked").val();
    var ques20 = $(cform).find("input[name='ques20']:checked").val();
    var ques21 = $(cform).find("input[name='ques21']:checked").val();
    var ques22 = $(cform).find("input[name='ques22']:checked").val();
    var ques23 = $(cform).find("input[name='ques23']:checked").val();
    var ques24 = $(cform).find("input[name='ques24']:checked").val();
    var ques25 = $(cform).find("input[name='ques25']:checked").val();
    var ques26 = $(cform).find("input[name='ques26']:checked").val();
    var ques27 = $(cform).find("input[name='ques27']:checked").val();
    var ques28 = $(cform).find("input[name='ques28']:checked").val();

    // Example usage:
    const answers = {
      ques1: ques1,
      ques2: ques2,
      ques3: ques3,
      ques4: ques4,
      ques5: ques5,
      ques6: ques6,
      ques7: ques7,
      ques8: ques8,
      ques9: ques9,
      ques10: ques10,
      ques11: ques11,
      ques12: ques12,
      ques13: ques13,
      ques14: ques14,
      ques15: ques15,
      ques16: ques16,
      ques17: ques17,
      ques18: ques18,
      ques19: ques19,
      ques20: ques20,
      ques21: ques21,
      ques22: ques22,
      ques23: ques23,
      ques24: ques24,
      ques25: ques25,
      ques26: ques26,
      ques27: ques27,
      ques28: ques28,
    };

    //console.log(answers);

    var res = efmrktng_calculateReadiness(answers);

    $(cform).find(".score-1").text(res["people"]);
    $(cform).find(".score-2").text(res["process"]);

    /*if (res["totalScore"] >= 0 && res["totalScore"] <= 60) {
      $(cform).find(".res-text-1").removeClass("hidden");
    } else if (res["totalScore"] >= 61 && res["totalScore"] <= 80) {
      $(cform).find(".res-text-2").removeClass("hidden");
    } else if (res["totalScore"] >= 81 && res["totalScore"] <= 140) {
      $(cform).find(".res-text-3").removeClass("hidden");
    }*/

    $(cform).find(".efmrktng_process_score").val(res["process"]);
    $(cform).find(".efmrktng_people_score").val(res["people"]);
    $(cform).find(".efmrktng_total_score").val(res["totalScore"]);

    console.log(res);

    const flowCounts = { Learning: 0, Reacting: 0, Driving: 0, Improving: 0 };
    $.each(res.details, function (key, item) {
      if (flowCounts.hasOwnProperty(item.flow)) {
        flowCounts[item.flow]++;
      }
    });

    console.log(flowCounts);
    efmrktng_updateValues({
      Learning: {
        x: flowCounts.Learning * -1,
        y: flowCounts.Learning,
        r: 15,
      },
      Driving: { x: flowCounts.Driving, y: flowCounts.Driving, r: 15 },
      Reacting: {
        x: flowCounts.Reacting * -1,
        y: flowCounts.Reacting * -1,
        r: 15,
      },
      Improving: {
        x: flowCounts.Improving,
        y: flowCounts.Improving * -1,
        r: 15,
      },
    });
  }
  // Main function to calculate results
  function efmrktng_calculateReadiness(answers) {
    let totalScore = 0;
    let count = 0;
    let results = {};

    let technology = 0;
    let data = 0;
    let strategy = 0;
    let policy = 0;

    let technology_max = 0;
    let data_max = 0;
    let strategy_max = 0;
    let policy_max = 0;

    for (let key in answers) {
      if (efmrktng_answerMap[key] && efmrktng_answerMap[key][answers[key]]) {
        const { score, flow, index, max } = efmrktng_answerMap[key][answers[key]];
        totalScore += score;
        count++;
        results[key] = { answer: answers[key], score, flow, index, max };
        if (index == "Technology") {
          technology = technology + score;
          technology_max = technology_max + max;
        } else if (index == "Strategy") {
          strategy = strategy + score;
          strategy_max = strategy_max + max;
        } else if (index == "Policy") {
          policy = policy + score;
          policy_max = policy_max + max;
        } else if (index == "Data") {
          data = data + score;
          data_max = data_max + max;
        }
      } else {
        results[key] = { answer: answers[key], score: null, flow: "Not found" };
      }
    }

    const averageScore = count > 0 ? (totalScore / count).toFixed(2) : 0;
    const people = Math.round(((strategy + policy) / (strategy_max + policy_max)) * 100);
    const process = Math.round(((technology + data) / (technology_max + data_max)) * 100);

    return {
      totalScore,
      people,
      process,
      averageScore,
      details: results,
    };
  }
});
