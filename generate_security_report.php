<?php

// Simple DOCX generator for security risk mitigation table
// This creates a basic XML structure that Word can read

function createSecurityReportDocx() {
    $docxContent = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
<w:body>

<!-- Title -->
<w:p>
    <w:pPr><w:jc w:val="center"/></w:pPr>
    <w:r>
        <w:rPr>
            <w:b/>
            <w:sz w:val="32"/>
            <w:color w:val="000000"/>
        </w:rPr>
        <w:t>🛡️ SECURITY RISK MITIGATION REPORT</w:t>
    </w:r>
</w:p>

<w:p>
    <w:pPr><w:jc w:val="center"/></w:pPr>
    <w:r>
        <w:rPr>
            <w:sz w:val="20"/>
            <w:color w:val="666666"/>
        </w:rPr>
        <w:t>Bebras Challenge 2025 - MKS System</w:t>
    </w:r>
</w:p>

<w:p><w:r><w:t></w:t></w:r></w:p>

<!-- Main Risk Table -->
<w:p>
    <w:r>
        <w:rPr><w:b/><w:sz w:val="24"/></w:rPr>
        <w:t>DETAILED SECURITY RISK ANALYSIS</w:t>
    </w:r>
</w:p>

<w:tbl>
    <w:tblPr>
        <w:tblStyle w:val="TableGrid"/>
        <w:tblW w:w="0" w:type="auto"/>
        <w:tblLook w:val="04A0" w:firstRow="1" w:lastRow="0" w:firstColumn="1" w:lastColumn="0" w:noHBand="0" w:noVBand="1"/>
    </w:tblPr>
    
    <!-- Table Header -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Risk Category</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Current Vulnerability</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Impact Level</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Mitigation Strategy</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Priority</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Status</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 1: Path Traversal -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFE6E6"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Path Traversal</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Direct file concatenation allows ../ attacks</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FF0000"/></w:tcPr><w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>CRITICAL</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Implement basename() + realpath() validation</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF0000"/></w:rPr><w:t>P0 - Immediate</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 2: Weak Authentication -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFE6E6"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Weak Authentication</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Predictable MD5 tokens based on date</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FF0000"/></w:tcPr><w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>CRITICAL</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>HMAC-SHA256 tokens with expiry + nonce</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF0000"/></w:rPr><w:t>P0 - Immediate</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 3: Information Disclosure -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFF2CC"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Information Disclosure</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Detailed error messages reveal file paths</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFFF00"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>MEDIUM</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Generic error messages in production</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF8C00"/></w:rPr><w:t>P1 - High</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 4: Direct File Access -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFE6E6"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Direct File Access</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>PDF files accessible without verification</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FF0000"/></w:tcPr><w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>CRITICAL</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>.htaccess deny rules + secure file serving</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF0000"/></w:rPr><w:t>P0 - Immediate</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 5: Rate Limiting -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFE6CC"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Rate Limiting</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>No protection against brute force attacks</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FF8C00"/></w:tcPr><w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>HIGH</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>IP-based rate limiting with time windows</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF8C00"/></w:rPr><w:t>P1 - High</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 6: Input Validation -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFE6CC"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Input Validation</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Minimal validation on user inputs</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FF8C00"/></w:tcPr><w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>HIGH</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Comprehensive input sanitization</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF8C00"/></w:rPr><w:t>P1 - High</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 7: Session Security -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFF2CC"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Session Security</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>No session management or CSRF protection</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFFF00"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>MEDIUM</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Secure session handling + CSRF tokens</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="0066CC"/></w:rPr><w:t>P2 - Medium</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 8: Error Handling -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFF2CC"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Error Handling</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>PHP errors exposed to users</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFFF00"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>MEDIUM</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Disable error display in production</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="0066CC"/></w:rPr><w:t>P2 - Medium</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 9: File Storage -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFF2CC"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>File Storage</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Sensitive data in JSON files</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFFF00"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>MEDIUM</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Move to encrypted database</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="808080"/></w:rPr><w:t>P3 - Low</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Risk 10: Transport Security -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFE6CC"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Transport Security</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>No HTTPS enforcement</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FF8C00"/></w:tcPr><w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>HIGH</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>SSL/TLS implementation</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF8C00"/></w:rPr><w:t>P1 - High</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:color w:val="FF0000"/></w:rPr><w:t>❌ Not Fixed</w:t></w:r></w:p></w:tc>
    </w:tr>
</w:tbl>

<w:p><w:r><w:t></w:t></w:r></w:p>

<!-- Risk Summary Table -->
<w:p>
    <w:r>
        <w:rPr><w:b/><w:sz w:val="24"/></w:rPr>
        <w:t>📊 RISK ASSESSMENT SUMMARY</w:t>
    </w:r>
</w:p>

<w:tbl>
    <w:tblPr>
        <w:tblStyle w:val="TableGrid"/>
        <w:tblW w:w="0" w:type="auto"/>
    </w:tblPr>
    
    <!-- Summary Header -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Risk Level</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Count</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Percentage</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Action Required</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Critical -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FF0000"/></w:tcPr><w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>🔴 CRITICAL</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>3</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>30%</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF0000"/></w:rPr><w:t>Immediate Fix Required</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- High -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FF8C00"/></w:tcPr><w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>🟠 HIGH</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>3</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>30%</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="FF8C00"/></w:rPr><w:t>Fix Within 1 Week</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Medium -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="FFFF00"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>🟡 MEDIUM</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>4</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>40%</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="808000"/></w:rPr><w:t>Fix Within 1 Month</w:t></w:r></w:p></w:tc>
    </w:tr>
</w:tbl>

<w:p><w:r><w:t></w:t></w:r></w:p>

<!-- Implementation Timeline -->
<w:p>
    <w:r>
        <w:rPr><w:b/><w:sz w:val="24"/></w:rPr>
        <w:t>🚀 IMPLEMENTATION TIMELINE</w:t>
    </w:r>
</w:p>

<w:tbl>
    <w:tblPr>
        <w:tblStyle w:val="TableGrid"/>
        <w:tblW w:w="0" w:type="auto"/>
    </w:tblPr>
    
    <!-- Timeline Header -->
    <w:tr>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Phase</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Deliverables</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="D9E1F2"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Risk Reduction</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Week 1 -->
    <w:tr>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Week 1</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Critical fixes: Path traversal, Weak tokens, Direct file access</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="90EE90"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>60% risk reduction</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Week 2 -->
    <w:tr>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Week 2</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>High priority: Rate limiting, Input validation, HTTPS</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="98FB98"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>85% risk reduction</w:t></w:r></w:p></w:tc>
    </w:tr>
    
    <!-- Month 1 -->
    <w:tr>
        <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Month 1</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Complete security overhaul: Sessions, Error handling, Database</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="ADFF2F"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>95% risk reduction</w:t></w:r></w:p></w:tc>
    </w:tr>
</w:tbl>

<w:p><w:r><w:t></w:t></w:r></w:p>

<!-- Recommendations -->
<w:p>
    <w:r>
        <w:rPr><w:b/><w:sz w:val="20"/></w:rPr>
        <w:t>💡 KEY RECOMMENDATIONS</w:t>
    </w:r>
</w:p>

<w:p><w:r><w:t>1. IMMEDIATE ACTIONS (This Week):</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Fix path traversal vulnerability using basename() and realpath()</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Implement secure HMAC tokens instead of predictable MD5</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Add .htaccess file to prevent direct PDF access</w:t></w:r></w:p>

<w:p><w:r><w:t></w:t></w:r></w:p>
<w:p><w:r><w:t>2. SHORT TERM (Next Week):</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Implement rate limiting to prevent brute force attacks</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Add comprehensive input validation and sanitization</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Enable HTTPS with proper SSL configuration</w:t></w:r></w:p>

<w:p><w:r><w:t></w:t></w:r></w:p>
<w:p><w:r><w:t>3. LONG TERM (This Month):</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Implement secure session management</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Replace JSON storage with encrypted database</w:t></w:r></w:p>
<w:p><w:r><w:t>   • Add comprehensive logging and monitoring</w:t></w:r></w:p>

<w:p><w:r><w:t></w:t></w:r></w:p>

<!-- Footer -->
<w:p>
    <w:pPr><w:jc w:val="center"/></w:pPr>
    <w:r>
        <w:rPr>
            <w:sz w:val="16"/>
            <w:color w:val="666666"/>
            <w:i/>
        </w:rPr>
        <w:t>Report Generated: ' . date('Y-m-d H:i:s') . ' | System: MKS Bebras Challenge 2025</w:t>
    </w:r>
</w:p>

</w:body>
</w:document>';

    return $docxContent;
}

// Generate the DOCX file
$docxContent = createSecurityReportDocx();

// Create a simple DOCX structure
$docxDir = 'temp_docx_' . time();
mkdir($docxDir);
mkdir($docxDir . '/word');
mkdir($docxDir . '/_rels');
mkdir($docxDir . '/word/_rels');

// Create the main document XML
file_put_contents($docxDir . '/word/document.xml', $docxContent);

// Create required DOCX structure files
file_put_contents($docxDir . '/[Content_Types].xml', 
'<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
<Default Extension="xml" ContentType="application/xml"/>
<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>');

file_put_contents($docxDir . '/_rels/.rels',
'<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>');

file_put_contents($docxDir . '/word/_rels/document.xml.rels',
'<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
</Relationships>');

// Create ZIP file (DOCX is a ZIP file)
$zip = new ZipArchive();
$docxFile = 'Security_Risk_Mitigation_Report_' . date('Y-m-d') . '.docx';

if ($zip->open($docxFile, ZipArchive::CREATE) === TRUE) {
    // Add files to ZIP
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($docxDir),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($docxDir) + 1);
            $zip->addFile($filePath, $relativePath);
        }
    }
    $zip->close();

    // Clean up temporary directory
    function deleteDirectory($dir) {
        if (!file_exists($dir)) return;
        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            is_dir("$dir/$file") ? deleteDirectory("$dir/$file") : unlink("$dir/$file");
        }
        rmdir($dir);
    }
    deleteDirectory($docxDir);

    echo "<h1>✅ Security Report Generated Successfully!</h1>";
    echo "<p><strong>File:</strong> <a href='$docxFile' download>$docxFile</a></p>";
    echo "<p><strong>File Size:</strong> " . number_format(filesize($docxFile) / 1024, 2) . " KB</p>";
    echo "<p><strong>Generated:</strong> " . date('Y-m-d H:i:s') . "</p>";
    echo "<br>";
    echo "<a href='$docxFile' download style='background-color: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>📥 Download Report</a>";
    echo "<br><br>";
    echo "<p><a href='index.php'>← Back to Main Page</a></p>";

} else {
    echo "Error: Could not create DOCX file.";
}
?>