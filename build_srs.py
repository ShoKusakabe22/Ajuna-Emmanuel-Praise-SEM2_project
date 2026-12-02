import docx
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml import parse_xml
from docx.oxml.ns import nsdecls

doc = docx.Document()

# Page Margins
for s in doc.sections:
    s.top_margin = Inches(1)
    s.bottom_margin = Inches(1)
    s.left_margin = Inches(1)
    s.right_margin = Inches(1)

def set_cell_bg(cell, hex_color):
    shd = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{hex_color}"/>')
    cell._tc.get_or_add_tcPr().append(shd)

# Student Header Banner (Strict adherence to User Global Guidelines)
# Header: Diploma in Software Engineering | Student Name: Ajuna Emmanuel | Semester: 2
header_table = doc.add_table(rows=1, cols=1)
header_table.alignment = WD_TABLE_ALIGNMENT.CENTER
header_table.autofit = False
header_table.columns[0].width = Inches(6.5)

hcell = header_table.cell(0, 0)
set_cell_bg(hcell, '0D1B2A')
hp = hcell.paragraphs[0]
hp.alignment = WD_ALIGN_PARAGRAPH.CENTER
hrun1 = hp.add_run('SAI PALI INSTITUTE OF TECHNOLOGY & MANAGEMENT\n')
hrun1.bold = True
hrun1.font.size = Pt(11)
hrun1.font.color.rgb = RGBColor(200, 151, 58) # Gold

hrun2 = hp.add_run('Course / Program: Diploma in Software Engineering\n')
hrun2.bold = True
hrun2.font.size = Pt(10)
hrun2.font.color.rgb = RGBColor(255, 255, 255)

hrun3 = hp.add_run('Student Name: Ajuna Emmanuel | Semester: 2\n')
hrun3.bold = True
hrun3.font.size = Pt(10)
hrun3.font.color.rgb = RGBColor(200, 151, 58)

hrun4 = hp.add_run('Subject: Semester II Dynamic Web Project — Software Requirements Specification')
hrun4.italic = True
hrun4.font.size = Pt(9.5)
hrun4.font.color.rgb = RGBColor(220, 220, 220)

doc.add_paragraph().paragraph_format.space_after = Pt(12)

# Title
p_title = doc.add_paragraph()
p_title.alignment = WD_ALIGN_PARAGRAPH.CENTER
r_title = p_title.add_run('SOFTWARE REQUIREMENTS SPECIFICATION\nVITORA HOLDINGS DYNAMIC WEB PLATFORM')
r_title.bold = True
r_title.font.size = Pt(15)
r_title.font.color.rgb = RGBColor(13, 27, 42)

p_sub = doc.add_paragraph()
p_sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
r_sub = p_sub.add_run('Full-Stack Dynamic Web Application Utilizing PHP, MySQL, Bootstrap, and jQuery\nDepartment of Software Engineering &bull; October 2026')
r_sub.italic = True
r_sub.font.size = Pt(10)
r_sub.font.color.rgb = RGBColor(100, 100, 100)
p_sub.paragraph_format.space_after = Pt(16)

def add_heading_1(text):
    h = doc.add_paragraph()
    h.paragraph_format.space_before = Pt(14)
    h.paragraph_format.space_after = Pt(4)
    r = h.add_run(text)
    r.bold = True
    r.font.size = Pt(12.5)
    r.font.color.rgb = RGBColor(13, 27, 42)
    return h

def add_heading_2(text):
    h = doc.add_paragraph()
    h.paragraph_format.space_before = Pt(10)
    h.paragraph_format.space_after = Pt(3)
    r = h.add_run(text)
    r.bold = True
    r.font.size = Pt(11)
    r.font.color.rgb = RGBColor(200, 151, 58)
    return h

def add_body(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(6)
    p.paragraph_format.line_spacing = 1.15
    r = p.add_run(text)
    r.font.size = Pt(10)
    r.font.color.rgb = RGBColor(40, 40, 40)
    return p

# 1. Introduction
add_heading_1('1. Introduction')
add_heading_2('1.1 Purpose')
add_body('This Software Requirements Specification document describes the software, hardware, functional, and structural requirements for the Vitora Holdings Dynamic Web Platform. This system transforms the static Semester 1 corporate website into an enterprise-grade full-stack web application that meets all guidelines established by the Department of Software Engineering at Sai Pali Institute of Technology and Management.')

add_heading_2('1.2 Scope of the System')
add_body('The application provides a dynamic platform comprising a secure user sign-up system, an authenticated login engine with session management, personalized dashboards for users and administrators, a contact inquiry management desk backed by MySQL and Google reCAPTCHA v3 with email notification dispatch, and a dynamic photo gallery with category sorting and media uploading capabilities.')

add_heading_2('1.3 Technology Stack')
add_body('Frontend Presentation Layer: HTML5, CSS3, Bootstrap 5 UI Framework, JavaScript, and jQuery 3.7.\nBackend Server Layer: PHP with PDO prepared statements.\nDatabase Layer: MySQL Relational Database Management System.\nSecurity and Communications: Google reCAPTCHA v3 API and PHPMailer notification handlers.')

# 2. Overall Description
add_heading_1('2. Overall System Description')
add_heading_2('2.1 Product Perspective')
add_body('The Vitora Holdings Dynamic Web Platform functions as a client-server web application. The frontend interface delivers responsive views on desktop, tablet, and mobile browsers using Bootstrap 5 and jQuery. The backend PHP server handles session states, sanitizes inputs, enforces authentication guards, and executes database queries against the MySQL relational database using PDO prepared statements.')

add_heading_2('2.2 User Roles and Characteristics')
add_body('Guest Visitor: An unauthenticated visitor who navigates public company pages, views operational gallery photos, submits inquiries through the CAPTCHA-protected contact desk, and creates a user account.')
add_body('Registered Client: An authenticated member who signs in through the session system, monitors personal inquiry communications, reviews active quotation requests, and updates account details.')
add_body('System Administrator: An authenticated corporate executive who oversees registered user accounts, uploads and manages dynamic photo gallery media, reviews contact inquiries, and records official responses.')

# 3. Functional Requirements
add_heading_1('3. Specific Functional Requirements')

add_heading_2('3.1 User Registration and Password Security')
add_body('Requirement 1.1: The registration interface shall collect the user full legal name, email address, telephone contact, and password.')
add_body('Requirement 1.2: The system shall validate input syntax and verify email uniqueness in the database before creating an account.')
add_body('Requirement 1.3: The system shall securely encrypt passwords using the native PHP password hashing function utilizing the bcrypt algorithm prior to database storage.')

add_heading_2('3.2 Login System and Session Management')
add_body('Requirement 2.1: The login interface shall authenticate user credentials against the database using password verification.')
add_body('Requirement 2.2: The system shall regenerate session identifiers upon successful login to prevent session fixation attacks.')
add_body('Requirement 2.3: The system shall store authentication state variables in the session superglobal and automatically direct administrators to the admin dashboard and regular clients to the user dashboard.')
add_body('Requirement 2.4: The system shall provide a sign out mechanism that unsets session variables, destroys session data on the server, and expires the session cookie.')

add_heading_2('3.3 Admin and User Dashboards')
add_body('Requirement 3.1: The client dashboard shall present an account overview, profile editor, history of submitted inquiries with status indicators, and active quotation requests.')
add_body('Requirement 3.2: The administrator dashboard shall display real-time counters for registered users, contact submissions, gallery photos, and commercial quotation requests.')
add_body('Requirement 3.3: The administrator console shall provide dedicated modules for gallery media management, inquiry inbox processing, and user directory role toggling.')

add_heading_2('3.4 Contact Form, MySQL Persistence, and Email Notifications')
add_body('Requirement 4.1: The contact form shall capture sender name, email address, phone number, subject, service pillar, and inquiry message.')
add_body('Requirement 4.2: The contact form shall integrate Google reCAPTCHA v3 verification to score and filter automated spam submissions.')
add_body('Requirement 4.3: The backend shall insert all valid contact submissions into the contact_submissions database table with client IP address and creation timestamp.')
add_body('Requirement 4.4: The system shall automatically trigger an email notification upon submission to alert administrators and log the dispatch event.')

add_heading_2('3.5 Dynamic Photo Gallery')
add_body('Requirement 5.1: The photo gallery shall dynamically query and display images and categories from the database.')
add_body('Requirement 5.2: The gallery shall provide category filter buttons powered by jQuery to sort images dynamically without refreshing the page.')
add_body('Requirement 5.3: The gallery shall feature an instant search filter powered by jQuery to match image titles and descriptions.')
add_body('Requirement 5.4: The gallery shall display an enlarged high-resolution image with metadata inside a Bootstrap modal lightbox when clicked.')
add_body('Requirement 5.5: The administrator gallery manager shall allow uploading image files, setting category assignments, defining descriptions, and toggling featured flags.')

# 4. Database Schema Structure
add_heading_1('4. Database Schema Structure')
add_body('The MySQL database vitora_db consists of five normalized tables with InnoDB engine and utf8mb4 encoding:')

table = doc.add_table(rows=6, cols=3)
table.alignment = WD_TABLE_ALIGNMENT.CENTER
table.autofit = False

headers = ['Table Name', 'Primary Key', 'Functional Purpose']
col_widths = [Inches(1.8), Inches(1.2), Inches(3.5)]

for i, h in enumerate(headers):
    c = table.cell(0, i)
    c.width = col_widths[i]
    set_cell_bg(c, '0D1B2A')
    p = c.paragraphs[0]
    r = p.add_run(h)
    r.bold = True
    r.font.size = Pt(9.5)
    r.font.color.rgb = RGBColor(200, 151, 58)

data = [
    ('users', 'id', 'Stores registered accounts, contact details, hashed passwords, roles, and timestamps.'),
    ('contact_submissions', 'id', 'Maintains customer inquiries, reCAPTCHA score, IP address, status, and replies.'),
    ('gallery_categories', 'id', 'Defines operational categories for organizing dynamic gallery media.'),
    ('gallery_images', 'id', 'Stores image file paths, titles, category relations, and featured highlight flags.'),
    ('quote_requests', 'id', 'Tracks B2B quotation requests, commercial volumes, and technical specifications.')
]

for row_idx, row_data in enumerate(data, start=1):
    for col_idx, text in enumerate(row_data):
        c = table.cell(row_idx, col_idx)
        c.width = col_widths[col_idx]
        if row_idx % 2 == 1:
            set_cell_bg(c, 'F7F3EE')
        p = c.paragraphs[0]
        r = p.add_run(text)
        r.font.size = Pt(9)
        r.font.color.rgb = RGBColor(30, 30, 30)

doc.add_paragraph().paragraph_format.space_after = Pt(12)

# 5. Non-Functional Requirements
add_heading_1('5. Non-Functional Requirements')
add_heading_2('5.1 Security Requirements')
add_body('All database interactions must use PDO prepared statements to safeguard against SQL injection. Input fields must be sanitized to prevent cross-site scripting attacks. Passwords must be hashed using bcrypt. Access control guards must protect administrative endpoints from unauthorized access.')

add_heading_2('5.2 Performance and Usability')
add_body('Page rendering shall be optimized through native CSS custom properties and lightweight jQuery scripts to ensure fast load times. The interface must be responsive across all screen dimensions using Bootstrap 5 fluid containers while preserving the corporate navy and gold visual identity with full dark and light mode toggle.')

# Save to Desktop
output_path = r'C:\Users\AEmmy22\Desktop\Ajuna_Emmanuel_Semester_II_Dynamic_Web_SRS.docx'
doc.save(output_path)
print(f'SRS successfully written to: {output_path}')
