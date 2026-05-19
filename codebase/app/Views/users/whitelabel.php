<div class="ai_main_wrap">
  <div class="ai_mainContent_wrap">
    <div class="ai_whitelable_Page">
      <div class="content_padding">
        <div class="ai_whitelable_box">
          <div class="ai_whitelable50 radius_border_bg">


            <h2 class="ai_common_heading mb_10">In order to get white-label access we need an instance & a mail server
              up and running. You are requested to follow the Instructions for the same.</h2>
            <p class="ai_common_subHeading mb_20">These products are most recommended to visitors based
              on their inputs.</p>


            <div class="ai_whitelable_box_section mt_50 ai_whitelable_box_bb1">
              <h4>AWS EC2 Configuration for Mail Server</h4>
              <p>In order to get white-label access we need an instance & a mail server up and running. You are
                requested to follow the Instructions for the same.
              </p>
              <ul class="ai_di_list">
                <li><span>vCPU</span>: Minimum <span>2 vCPU</span>, Maximum <span>4 vCPU</span></li>
                <li><span>RAM</span>: Either <span>8GB </span>, or <span>16GB</span></li>
                <li><span>Storage: 500GB </span></li>
              </ul>
            </div>

            <div class="ai_whitelable_box_section ai_whitelable_box_bb1">
              <h4>1 Choose an EC2 Instance Type </h4>
              <p>Select an EC2 instance that meets your resource requirements:</p>
              <ul class="ai_di_list">
                <li><span>t3.xlarge: </span>4 vCPUs, 16GB RAM, 500GB EBS storage</li>
                <li><span>t3.large: </span>2 vCPUs, 8GB RAM, 500GB EBS storage </li>
              </ul>
              <p class="mt_20">For <span>high email traffic </span>, use <span>t3.xlarge</span> or <span>m5.xlarge</span>.</p>
              <p>For <span>moderate usage </span>, <span>t3.large</span> or <span> m5.large</span>will be sufficient.
              </p>
            </div>

            <div class="ai_whitelable_box_section ai_whitelable_box_bb1">
              <h4>2 Launch the EC2 Instance </h4>

              <ol class="ai_di_list">
                <li>Open <span> AWS Console </span> and navigate to <span>EC2. </span>. </li>
                <li>Click <span> Launch Instance </span> and select <span>Ubuntu 22.04 LTS</span> as the OS. </li>
                <li>Choose an instance type from the options above. </li>
                <li>Configure storage by setting <span>500GB EBS (SSD) </span>. </li>
                <li>Assign a <span>Static Elastic IP </span> to ensure a fixed IP address. </li>
                <li>Ensure <span>outbound SMTP (Port 25) is allowed </span> (AWS blocks it by default).</li>
              </ol>
            </div>

            <div class="ai_whitelable_box_section ai_whitelable_box_bb1">
              <h4>3 Configure DNS for Mail Server
              </h4>
              <p>To ensure proper email routing, update your domain's DNS records:
              </p>
              <ul class="ai_di_list">
                <li><span>A Record: </span>Point mail.your-domain.com to your EC2 Elastic IP.
                </li>
              </ul>
            </div>

            <div class="ai_whitelable_box_section ai_whitelable_box_bb1">
              <h4>4 Enable Outbound SMTP (Port 25)
              </h4>

              <p>AWS restricts outbound SMTP (Port 25). To unblock it:
              </p>

              <ol class="ai_di_list">
                <li>Open request <span> Reverse DNS (PTR record) setup </span> via AWS Support.. </li>
              </ol>
            </div>

            <div class="ai_whitelable_box_section ">
              <h4 class="mt_30">Once you are done with all the setup, Please reach out us at <a href="mailto:support@productaccess.zohodesk.in" class="primary_color fw600 " style="cursor: text;">support@productaccess.zohodesk.in</a>  and share the EC2 access details with root permissions, and provide access to the DNS management panel to create the required DNS records.  </h4>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>